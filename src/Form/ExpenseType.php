<?php

namespace App\Form;

use App\Entity\Expense;
use App\Entity\Family;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ExpenseType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', null, [
                'label' => 'Libellé de la dépense',
                'attr' => ['placeholder' => 'Ex: Courses, Facture, École...'],
            ])
            ->add('amount', NumberType::class, [
                'label' => 'Montant (DH)',
                'scale' => 2,
                'attr' => ['placeholder' => '0.00'],
            ])
            ->add('category', ChoiceType::class, [
                'label' => 'Catégorie',
                'choices' => [
                    'Alimentation' => 'Alimentation',
                    'Factures & Maison' => 'Factures & Maison',
                    'École & Éducation' => 'École & Éducation',
                    'Santé' => 'Santé',
                    'Transport' => 'Transport',
                    'Autre' => 'Autre',
                ],
            ])
            ->add('spentAt', DateType::class, [
                'label' => 'Date',
                'widget' => 'single_text',
                'data' => new \DateTimeImmutable(),
            ])
            ->add('family', EntityType::class, [
                'class' => Family::class,
                'choice_label' => 'lastname',
                'placeholder' => 'Choisir un membre...',
                'label' => 'Membre de la famille',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Expense::class,
        ]);
    }
}
