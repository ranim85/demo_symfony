<?php

namespace App\Controller;

use App\Entity\Comment;
use App\Form\CommentType;
use App\Entity\Article;
use App\Form\ArticleType;
use App\Repository\ArticleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BlogController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function home(): Response
    {
        return $this->render('blog/home.html.twig');
    }

    #[Route('/blog', name: 'blog_index', methods: ['GET'])]
    public function index(ArticleRepository $repo): Response
    {
        $articles = $repo->findAll();

        return $this->render('blog/index.html.twig', [
            'articles' => $articles,
        ]);
    }

    #[Route('/blog/{id}', name: 'blog_show', methods: ['GET','POST'])]
    public function show(
        Article $article,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {

    // 1️ Créer un nouveau commentaire
    $comment = new Comment();
    $comment->setArticle($article);
    $comment->setCreatedAt(new \DateTimeImmutable());

    // 2️ Créer le formulaire
    $form = $this->createForm(CommentType::class, $comment);
    $form->handleRequest($request);

    // 3️ Traitement du formulaire
    if ($form->isSubmitted() && $form->isValid()) {

        $entityManager->persist($comment);
        $entityManager->flush();

        $this->addFlash('success', 'Commentaire ajouté !');

        return $this->redirectToRoute('blog_show', [
            'id' => $article->getId()
        ]);
    }

    // 4️ Trier les commentaires (plus récent → ancien)
    $comments = $article->getComments()->toArray();

    usort($comments, function($a, $b) {
        return $b->getCreatedAt() <=> $a->getCreatedAt();
    });

    // 5 Rendu
    return $this->render('blog/show.html.twig', [
        'article' => $article,
        'comments' => $comments,
        'commentForm' => $form->createView(),
    ]);
}

    #[Route('/blog/new', name: 'blog_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $article = new Article();

        $form = $this->createForm(ArticleType::class, $article);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $article->setCreatedAt(new \DateTimeImmutable());

            $entityManager->persist($article);
            $entityManager->flush();

            $this->addFlash('success', 'Article créé avec succès !');

            return $this->redirectToRoute('blog_show', [
                'id' => $article->getId()
            ]);
        }

        return $this->render('blog/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/blog/{id}/edit', name: 'blog_edit', methods: ['GET', 'POST'])]
    public function edit(Article $article, Request $request, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ArticleType::class, $article);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $entityManager->flush();

            $this->addFlash('success', 'Article mis à jour avec succès !');

            return $this->redirectToRoute('blog_show', [
                'id' => $article->getId()
            ]);
        }

        return $this->render('blog/edit.html.twig', [
            'form' => $form->createView(),
            'article' => $article,
        ]);
    }

    #[Route('/blog/{id}', name: 'blog_delete', methods: ['POST'])]
    public function delete(Request $request, Article $article, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$article->getId(), $request->request->get('_token'))) {

            $entityManager->remove($article);
            $entityManager->flush();

            $this->addFlash('success', 'Article supprimé avec succès !');
        }

        return $this->redirectToRoute('blog_index');
    }
}
