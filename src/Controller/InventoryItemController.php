<?php

namespace App\Controller;

use App\Entity\InventoryItem;
use App\Form\InventoryItemType;
use App\Repository\InventoryItemRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/inventory-item')]
final class InventoryItemController extends AbstractController
{
    #[Route(name: 'app_inventory_item_index', methods: ['GET'])]
    public function index(InventoryItemRepository $inventoryItemRepository): Response
    {
        return $this->render('inventory_item/index.html.twig', [
            'inventory_items' => $inventoryItemRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_inventory_item_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $inventoryItem = new InventoryItem();
        $form = $this->createForm(InventoryItemType::class, $inventoryItem);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($inventoryItem);
            $entityManager->flush();

            return $this->redirectToRoute('app_inventory_item_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('inventory_item/new.html.twig', [
            'inventory_item' => $inventoryItem,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_inventory_item_show', methods: ['GET'])]
    public function show(InventoryItem $inventoryItem): Response
    {
        return $this->render('inventory_item/show.html.twig', [
            'inventory_item' => $inventoryItem,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_inventory_item_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, InventoryItem $inventoryItem, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(InventoryItemType::class, $inventoryItem);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_inventory_item_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('inventory_item/edit.html.twig', [
            'inventory_item' => $inventoryItem,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_inventory_item_delete', methods: ['POST'])]
    public function delete(Request $request, InventoryItem $inventoryItem, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$inventoryItem->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($inventoryItem);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_inventory_item_index', [], Response::HTTP_SEE_OTHER);
    }
}
