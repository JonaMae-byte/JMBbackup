<?php

namespace App\Controller;
use App\Entity\OrderItem;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use App\Entity\Order;
use App\Form\OrderType;
use App\Repository\OrderRepository;
use App\Repository\ProductRepository;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/ordering')]
class OrderingController extends AbstractController
{

    
    #[Route('/', name: 'app_ordering', methods: ['GET'])]
    public function index(
        OrderRepository $orderRepository, 
        ProductRepository $productRepository,
        CategoryRepository $categoryRepository
    ): Response {
        return $this->render('ordering/index.html.twig', [
            'orders' => $orderRepository->findAll(),
            'products' => $productRepository->findAll(),
            'categories' => $categoryRepository->findAll(), // ⭐ Categories for filter dropdown
        ]);
    }

    #[Route('/new', name: 'app_ordering_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $order = new Order();
        $form = $this->createForm(OrderType::class, $order);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($order);
            $em->flush();

            return $this->redirectToRoute('app_ordering');
        }

        return $this->render('ordering/new.html.twig', [
            'order' => $order,
            'form' => $form,
        ]);
    }

    #[Route('/show/{id}', name: 'app_ordering_show', methods: ['GET'])]
    public function show(Order $order): Response
    {
        return $this->render('ordering/show.html.twig', [
            'order' => $order,
        ]);
    }

    #[Route('/edit/{id}', name: 'app_ordering_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Order $order, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(OrderType::class, $order);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            return $this->redirectToRoute('app_ordering');
        }

        return $this->render('ordering/edit.html.twig', [
            'order' => $order,
            'form' => $form,
        ]);
    }

    #[Route('/delete/{id}', name: 'app_ordering_delete', methods: ['POST'])]
    public function delete(Request $request, Order $order, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$order->getId(), $request->get('_token'))) {
            $em->remove($order);
            $em->flush();
        }

        return $this->redirectToRoute('app_ordering');
    }

    #[Route('/checkout', name: 'app_ordering_checkout')]
    public function checkout(
        Request $request,
        SessionInterface $session,
        EntityManagerInterface $em,
        ProductRepository $productRepo
    ): Response {

        $cart = $session->get('cart', []);

        if (empty($cart)) {
            $this->addFlash('error', 'Your cart is empty.');
            return $this->redirectToRoute('cart_index');
        }

        // ⭐ Build full cart details for Twig
        $cartItems = [];

        foreach ($cart as $productId => $data) {
            $product = $productRepo->find($productId);
            if (!$product) continue;

            $cartItems[$productId] = [
                'name' => $product->getName(),
                'price' => $product->getPrice(),
                'qty' => $data['qty'],
            ];
        }

        // ⭐ When placing the order (POST)
        if ($request->isMethod('POST')) {

            $order = new Order();
            $order->setCustomerName($request->request->get('customer_name'));
            $order->setStatus("Pending");
            $order->setCreatedAt(new \DateTimeImmutable());


            if ($this->getUser()) {
                $order->setUser($this->getUser());
            }

            $em->persist($order);

            // ⭐ Save Order Items
            foreach ($cart as $productId => $data) {
                $product = $productRepo->find($productId);
                if (!$product) continue;

                $item = new OrderItem();
                $item->setOrder($order);
                $item->setProduct($product); // <-- correct
                $item->setQuantity($data['qty']);
                $item->setPrice($product->getPrice());
                $item->setSubtotal($product->getPrice() * $data['qty']);

                $em->persist($item);

                }

            $em->flush();

            // Clear cart
            $session->remove('cart');
            
            $this->addFlash('success', 'Your order has been placed successfully!');

            return $this->redirectToRoute('my_orders');
            
        }
            
        // ⭐ Render checkout with full product details
        return $this->render('ordering/checkout.html.twig', [
            'cart' => $cartItems,
        ]);
    }

}
