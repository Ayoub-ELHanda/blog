<?php

namespace App\Controller;

use App\Entity\Post;
use App\Form\PostType;
use App\Repository\PostRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class AdminController extends AbstractController
{
    private function slugify(string $text): string
    {
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
        $text = preg_replace('/[\s-]+/', '-', trim($text));
        return $text;
    }

    #[Route('/', name: 'admin_index')]
    public function index(PostRepository $postRepo): Response
    {
        return $this->render('admin/index.html.twig', [
            'posts' => $postRepo->findAll(),
        ]);
    }

    #[Route('/post/new', name: 'admin_post_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $post = new Post();
        $form = $this->createForm(PostType::class, $post);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $post->setSlug($this->slugify($post->getTitle()) . '-' . uniqid());
            $post->setAuthor($this->getUser());
            $em->persist($post);
            $em->flush();

            return $this->redirectToRoute('admin_index');
        }

        return $this->render('admin/post_form.html.twig', [
            'form' => $form,
            'title' => 'New Post',
        ]);
    }

    #[Route('/post/{id}/edit', name: 'admin_post_edit')]
    public function edit(Post $post, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(PostType::class, $post);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $post->setSlug($this->slugify($post->getTitle()) . '-' . uniqid());
            $em->flush();

            return $this->redirectToRoute('admin_index');
        }

        return $this->render('admin/post_form.html.twig', [
            'form' => $form,
            'title' => 'Edit Post',
        ]);
    }

    #[Route('/post/{id}/delete', name: 'admin_post_delete', methods: ['POST'])]
    public function delete(Post $post, EntityManagerInterface $em): Response
    {
        $em->remove($post);
        $em->flush();

        return $this->redirectToRoute('admin_index');
    }
}
