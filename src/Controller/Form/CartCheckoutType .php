<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;

class CartCheckoutType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('qty', IntegerType::class, [
                'label' => 'Quantity',
                'attr' => [
                    'class' => 'form-control',
                    'min' => 1,
                    'max' => 5
                ]
            ])
            ->add('variant', ChoiceType::class, [
                'label' => 'Color',
                'choices' => [
                    'Black' => 'black',
                    'White' => 'white',
                    'Gray' => 'gray'
                ],
                'attr' => ['class' => 'form-select']
            ]);
    }
}
