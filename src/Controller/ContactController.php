<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

class ContactController extends AbstractController
{
    #[Route('/contact', name: 'app_contact')]
    public function index(Request $request): Response
    {
    //forma
        $form = $this->createFormBuilder()
            ->add('name', TextType::class, ['label' => 'Ваше ім\'я', 'attr' => ['class' => 'border p-2 w-full mb-4 rounded']])
            ->add('email', EmailType::class, ['label' => 'Ваш Email', 'attr' => ['class' => 'border p-2 w-full mb-4 rounded']])
            ->add('message', TextareaType::class, ['label' => 'Яку гру оглянути?', 'attr' => ['class' => 'border p-2 w-full mb-4 rounded', 'rows' => 4]])
            ->add('submit', SubmitType::class, ['label' => 'Надіслати', 'attr' => ['class' => 'bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700 font-bold']])
            ->getForm();
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            
            
            // flash pow
            $this->addFlash('success', 'Дякуємо! Ваша пропозиція успішно надіслана. Ми розглянемо цю гру.');

            
            return $this->redirectToRoute('app_contact');
        }

        
        return $this->render('contact/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
