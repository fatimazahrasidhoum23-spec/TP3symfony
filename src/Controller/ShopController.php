<?php

namespace App\Controller;
use App\Form\CartCheckoutType;


use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


class ShopController extends AbstractController
{
    #[Route('/shop/product', name: 'shop_product')]
    public function product(Request $request): Response
    {
        $form = $this->createForm(CartCheckoutType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->addFlash('success', 'Item added to cart!');
        }

          return $this->render('shop/product.html.twig', [
            'form' => $form->createView()
        ]);
    }
}
