<?php

namespace App\Form;

use App\Entity\Article;
use App\Entity\Comment;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CommentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title',TextType::class,[
                'label'=>'Titre du commentaire',
                'attr'=>['class'=>'form-control']
            ])
             ->add('content', TextareaType::class, [
            'label' => 'Votre commentaire',
            'attr' => ['rows' => 5, 'class' => 'form-control']
            ])
            ->add('author', TextType::class, [
                'label' => 'Votre nom',
                'attr' => ['class' => 'form-control']
            ]);
           
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Comment::class,
        ]);
    }
}
