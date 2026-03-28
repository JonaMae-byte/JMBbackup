<?php

namespace App\Controller;

use App\Entity\Product;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CartController extends AbstractController
{
    #[Route('/cart', name: 'cart_index')]
    public function index(SessionInterface $session, ProductRepository $productRepo): Response
    {
        $cart = $session->get('cart', []);
        $items = [];
        $total = 0;

        foreach ($cart as $productId => $data) {
            $product = $productRepo->find($productId);
            if (!$product) continue;

            $qty = $data['qty'];
            $subtotal = $product->getPrice() * $qty;
            $total += $subtotal;

            $items[] = [
                'product' => $product,
                'qty' => $qty,
                'subtotal' => $subtotal
            ];
        }

        return $this->render('cart/index.html.twig', [
            'items' => $items,
            'total' => $total
        ]);
    }

    #[Route('/cart/add/{id}', name: 'cart_add')]
    public function addToCart($id, SessionInterface $session): Response
    {
        $cart = $session->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty']++;
        } else {
            $cart[$id] = ['qty' => 1];
        }

        $session->set('cart', $cart);
        return $this->redirectToRoute('cart_index');
    }

    #[Route('/cart/remove/{id}', name: 'cart_remove')]
    public function remove($id, SessionInterface $session): Response
    {
        $cart = $session->get('cart', []);
        unset($cart[$id]);

        $session->set('cart', $cart);
        return $this->redirectToRoute('cart_index');
    }

    #[Route('/cart/add/ajax/{id}', name: 'cart_add_ajax', methods: ['POST'])]
    public function addAjax(Product $product, SessionInterface $session): JsonResponse
    {
        $cart = $session->get('cart', []);
        $id = $product->getId();

        if (isset($cart[$id])) {
            $cart[$id]['qty']++;
        } else {
            $cart[$id] = ['qty' => 1];
        }

        $session->set('cart', $cart);

        $count = array_sum(array_column($cart, 'qty'));

        return new JsonResponse([
            'success' => true,
            'name' => $product->getName(),
            'count' => $count
        ]);
    }

    #[Route('/cart/count', name: 'cart_count')]
    public function cartCount(SessionInterface $session): JsonResponse
    {
        $cart = $session->get('cart', []);
        $count = array_sum(array_column($cart, 'qty'));

        return new JsonResponse(['count' => $count]);
    }
}
