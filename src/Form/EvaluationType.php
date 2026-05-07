<?php

namespace App\Form;

use App\Entity\Evaluation;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Max;
use Symfony\Component\Validator\Constraints\Min;

class EvaluationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('score', IntegerType::class, [
                'label' => 'Note (/10)',
                'attr'  => [
                    'min' => 0,
                    'max' => 10,
                    'class' => 'form-control',
                ],
                'constraints' => [
                    new Min(0),
                    new Max(10),
                ],
            ])
            ->add('comment', TextareaType::class, [
                'label'    => 'Commentaire',
                'required' => false,
                'attr'     => [
                    'rows'  => 2,
                    'class' => 'form-control',
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Evaluation::class,
        ]);
    }
}
