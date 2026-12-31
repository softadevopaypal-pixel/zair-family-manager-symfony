<?php

namespace App\Form;

use App\Entity\Family;
use App\Entity\HizbQuran;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class HizbQuranType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('numberhizb', null, [
    'label' => 'Numéro du Hizb',
])
->add('family', EntityType::class, [
    'class' => Family::class,
    'choice_label' => 'lastname',
    'placeholder' => 'Choisir une famille...',
    'label' => 'Famille',
])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => HizbQuran::class,
        ]);
    }
}
