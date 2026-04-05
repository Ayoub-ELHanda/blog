<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Post;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PostType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => false,
                'attr'  => [
                    'placeholder' => 'Enter an engaging title...',
                ],
            ])
            ->add('content', TextareaType::class, [
                'label' => false,
                'attr'  => [
                    'placeholder' => 'Write your article here...',
                    'rows'        => 14,
                ],
            ])
            ->add('category', EntityType::class, [
                'label'        => false,
                'class'        => Category::class,
                'choice_label' => 'name',
                'required'     => false,
                'placeholder'  => '— No category —',
            ])
            ->add('published', CheckboxType::class, [
                'label'    => 'Publish immediately',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Post::class,
        ]);
    }
}
