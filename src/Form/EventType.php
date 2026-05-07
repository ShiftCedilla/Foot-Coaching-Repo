<?php

namespace App\Form;

use App\Entity\Event;
use App\Entity\Team;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EventType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', null, [
                'label' => 'Titre',
            ])
            ->add('type', null, [
                'label' => 'Type',
            ])
            ->add('dateStart', null, [
                'widget' => 'single_text',
                'label' => 'Date de début',
            ])
            ->add('dateEnd', null, [
                'widget' => 'single_text',
                'label' => 'Date de fin',
                'required' => false,
            ])
            ->add('location', null, [
                'label' => 'Lieu',
                'required' => false,
            ])
            ->add('description', null, [
                'label' => 'Description',
                'required' => false,
            ])
            ->add('team', EntityType::class, [
                'class' => Team::class,
                'choice_label' => 'name',
                'label' => 'Équipe',
                'placeholder' => 'Sélectionner une équipe',
            ])
            ->add('user', EntityType::class, [
                'class' => User::class,
                'choice_label' => 'email',
                'label' => 'Coach',
                'placeholder' => 'Sélectionner un coach',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Event::class,
        ]);
    }
}
