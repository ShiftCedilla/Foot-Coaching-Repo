<?php

namespace App\Form;

use App\Entity\Level;
use App\Entity\Player;
use App\Entity\Team;
use App\Enum\PlayerPosition;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PlayerType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('firstName', null, [
                'label' => 'Prénom',
            ])
            ->add('lastName', null, [
                'label' => 'Nom',
            ])
            ->add('birthDate', null, [
                'widget' => 'single_text',
                'label' => 'Date de naissance',
            ])
            ->add('licenseNumber', null, [
                'label' => 'Numéro de licence',
            ])
            ->add('jerseyNumber', null, [
                'label' => 'Numéro de maillot',
            ])
            ->add('position', EnumType::class, [
                'class'        => PlayerPosition::class,
                'choice_label' => fn(PlayerPosition $p) => $p->label(),
                'label'        => 'Poste',
                'placeholder'  => '-- Sélectionner --',
                'required'     => false,
            ])
            ->add('status', null, [
                'label' => 'Statut',
            ])
            ->add('strongFoot', null, [
                'label' => 'Pied fort',
            ])
            ->add('level', EntityType::class, [
                'class' => Level::class,
                'choice_label' => 'name',
                'label' => 'Niveau',
                'placeholder' => 'Sélectionner un niveau',
                'required' => false,
            ])
            ->add('team', EntityType::class, [
                'class' => Team::class,
                'choice_label' => 'name',
                'label' => 'Équipe',
                'placeholder' => 'Sélectionner une équipe',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Player::class,
        ]);
    }
}
