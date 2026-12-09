<?php
namespace App\Service;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class CartService{
    private const KEY = '_cart';
    private $requestStack;
    public function __construct(RequestStack $requestStack)
    {
        $this->requestStack = $requestStack;
    }
    public function getSession()
    {
        return $this->requestStack->getSession();
    }
    public function getCart(): array {
        return $this->getSession()->get(self::KEY, []);
    }
    public function add(int $id, int $quantity = 1){
        $cart = $this->getCart();
        //Sólo añadimos si no lo está 
        if (!array_key_exists($id, $cart))
            $cart[$id] = $quantity;
        $this->getSession()->set(self::KEY, $cart);
    }

    public function update(int $id, int $quantity): void
    {
        $cart = $this->getCart();
        $cart[$id] = $quantity;
        $this->getSession()->set(self::KEY, $cart);
    }

    public function delete(int $id): void
    {
        $cart = $this->getCart();
        unset($cart[$id]);
        $this->getSession()->set(self::KEY, $cart);
    }

    public function totalItems(): int {
        $cart = $this->getCart();
        $total = 0;
        foreach ($cart as $id => $quantity) {
            $total += $quantity;
        }
        return $total;
    }
}
