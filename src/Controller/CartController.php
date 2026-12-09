<?php

namespace App\Controller;

use App\Entity\Product;
use App\Service\CartService;
use App\Service\ProductService;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;

#[Route(path:'/cart')]
class CartController extends AbstractController
{
    private $repository;
    private $cart;
    private $productsService;
    
    //Symfony inyecta CartService como una dependencia
    public  function __construct(ProductRepository $repository, CartService $cart, ProductService $productsService)
    {
        $this->repository = $repository;
        $this->cart = $cart;
        $this->productsService = $productsService;
    }

    #[Route('/', name: 'app_cart')]
    public function index(): Response
    {
    $products = $this->repository->getFromCart($this->cart);
    //hay que añadir la cantidad de cada producto
    $items = [];
    $totalCart = 0;
    foreach($products as $product){
        $item = [
            "id"=> $product->getId(),
            "name" => $product->getName(),
            "price" => $product->getPrice(),
            "photo" => $product->getPhoto(),
            "quantity" => $this->cart->getCart()[$product->getId()]
        ];
        // Actualizar el total
        $totalCart += $item["quantity"] * $item["price"];
        //Añadir 
        $items[] = $item;
    }

    return $this->render('cart/cart.html.twig', ['items' => $items, 'totalCart' => $totalCart]);
    }




    #[Route('/add', name: 'cart_add', methods: ['POST'])]
    public function cart_add(Request $request): JsonResponse
    {
        //Cogemos el id del producto a añadir del cuerpo de la petición
        $id = $request->request->getInt('id') ?? -1; // El valor -1 no está en ningún producto, así que devolverá 404 si no se pasa un id válido
        $product = $this->productsService->getProduct($id);
        if (!$product)
            return new JsonResponse("[]", JsonResponse::HTTP_NOT_FOUND);

        $this->cart->add($id, 1);
		//Convertimos a JSON
        $data = $this->productsService->toCartItem($product);
        $data["totalItems"] = $this->cart->totalItems();
        
        return $this->json($data, JsonResponse::HTTP_CREATED, []);
    }

    #[Route('/products/update', name: 'cart_update', methods: ['PATCH'])]
    public function cart_update(Request $request): JsonResponse
    {
        $payload = json_decode($request->getContent(), true) ?? [];
        $id = (int) ($payload['id'] ?? $request->request->getInt('id', -1));
        $quantity = (int) ($payload['quantity'] ?? $request->request->getInt('quantity', 1));

        $product = $this->productsService->getProduct($id);
        if (!$product) {
            return new JsonResponse([], JsonResponse::HTTP_NOT_FOUND);
        }

        if ($quantity < 1) {
            $quantity = 1;
        }

        $this->cart->update($id, $quantity);

        $data = $this->productsService->toCartItem($product);
        $data["totalItems"] = $this->cart->totalItems();

        return $this->json($data, JsonResponse::HTTP_OK);
    }

    #[Route('/delete', name: 'cart_delete', methods: ['DELETE'])]
    public function cart_delete(Request $request): JsonResponse
    {
        $payload = json_decode($request->getContent(), true) ?? [];
        $id = (int) ($payload['id'] ?? $request->request->get('id', $request->query->get('id', -1)));

        $this->cart->delete($id);

        $products = $this->repository->getFromCart($this->cart);
        $totalCart = 0;
        foreach ($products as $product) {
            $quantity = $this->cart->getCart()[$product->getId()] ?? 0;
            $totalCart += $quantity * $product->getPrice();
        }

        return $this->json([
            'totalCart' => $totalCart,
            'totalItems' => $this->cart->totalItems()
        ], JsonResponse::HTTP_OK);
    }

}
 ?>
