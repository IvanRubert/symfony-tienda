//Immediately-Invoked Function Expression (IIFE)
(function(){
    // Este es el id de la ventana modal del carrito
    const cartModal = $("#cart-modal");
    
    // Evento click en todos los enlaces del producto con clase `open-cart-modal`
    $( "a.open-cart-modal" ).click(function(event) {      
        // Nos prevenimos de que el enlace no recargue la página
        event.preventDefault();

        // Hemos añadido el atributo `data-id` para poder saber qué producto añadir 
        const id = $( this ).attr('data-id');
        // Ruta POST de CartController::cart_add
        const href = '/cart/add';
        fetch(href, {
          method: 'POST',
          body: new URLSearchParams({ id: id })
        })
          .then(response => {
            if (!response.ok) {
              throw new Error(`Error HTTP: ${response.status}`);
            }
            return response.json();
          })
          .then(data => {
            // Actualizamos los datos del modal _infoCart.html.twig con la respuesta JSON
            cartModal.find(".name").text(data.name);
            cartModal.find("#quantity").val(data.quantity);
            cartModal.find("img").attr("src", "/img/" + data.photo);
            cartModal.find(".update").attr("data-id", data.id);

            // Mostrar la ventana
            cartModal.modal('show');
          })
          .catch(error => {
            console.error('Error al añadir el producto al carrito:', error);
          });
    });

    // Evento click en el botón `update` de la ventana modal del carrito
    cartModal.find(".update").click(function(event) {
        event.preventDefault();

        const id = $(this).attr('data-id');
        const quantity = cartModal.find("#quantity").val();

        fetch('/cart/products/update', {
          method: 'PATCH',
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({ id: id, quantity: quantity })
        })
          .then(response => {
            if (!response.ok) {
              throw new Error(`Error HTTP: ${response.status}`);
            }
            return response.json();
          })
          .then(data => {
            cartModal.find("#quantity").val(data.quantity);
          })
          .catch(error => {
            console.error('Error al actualizar el producto:', error);
          });
    });

    // La ventana tiene un botón con la clase `closeCart` para esconder la modal
    $(".closeCart").click(function (e) {
      cartModal.modal('hide');
    });
})();

//Immediately-Invoked Function Expression (IIFE)
(function(){
    // Este es el id de la ventana modal
    const infoProduct = $("#infoProduct");
    
    // Evento click en todos los enlaces del producto con clase `open-info-product`
    $( "a.open-info-product" ).click(function(event) {      
        // Nos prevenimos de que el enlace no recargue la página
        event.preventDefault();

        // Hemos añadido el atributo `data-id` para poder saber que producto pedir 
        const id = $( this ).attr('data-id');
        // Esta es la ruta a la api
        const href = `/api/productos/${id}`;
        fetch(href)
          .then(response => {
            if (!response.ok) {
              throw new Error(`Error HTTP: ${response.status}`);
            }
            return response.json();
          })
          .then(data => {
            // Cuando devuelve los datos, `data` tiene los datos en json y ya puedo
            // sustituir la plantilla con los datos correctos
            $(infoProduct).find("#productName").text(data.name);
            $(infoProduct).find("#productPrice").text(data.price);
            $(infoProduct).find("#productImage").attr("src", "/img/" + data.photo);

            // Mostrar la ventana
            infoProduct.modal('show');
          })
          .catch(error => {
            console.error('Error al cargar el producto:', error);
          });
        });
    // La ventana tiene un botón con la clase `closeInfoProduct` que haremos que esconda la modal
    $(".closeInfoProduct").click(function (e) {
      infoProduct.modal('hide');
    });
})();

//Immediately-Invoked Function Expression (IIFE)
(function(){
    // Evento click en los botones para eliminar productos del carrito
    $(".remove-from-cart").click(function(event) {
        event.preventDefault();

        const id = $(this).attr('data-id');

        $.ajax({
            url: '/cart/delete',
            type: 'DELETE',
            contentType: 'application/json',
            data: JSON.stringify({ id: id }),
            success: function(data) {
                // Eliminar el contenedor del producto
                $(`#item-${id}`).remove();
                // Actualizar el total del carrito
                $("#totalCart").text(`Total ${data.totalCart} €`);
            },
            error: function(error) {
                console.error('Error al eliminar el producto del carrito:', error);
            }
        });
    });
})();
