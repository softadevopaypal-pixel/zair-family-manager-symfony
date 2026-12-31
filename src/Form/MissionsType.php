<?php

namespace App\Form;

use App\Entity\Missions;
use App\Entity\Family;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MissionsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('mission', null, [
                'label' => 'Intitulé de la mission',
            ])
        
->add('status', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'À faire' => 'À faire',
                    'En cours' => 'En cours',
                    'Terminée' => 'Terminée',
                ],
])
// Le champ pour sélectionner la Family (clé étrangère)
            ->add('family', EntityType::class, [
                'class' => Family::class,
                'choice_label' => 'LastName', // Affiche le nom de la famille dans la liste
                'placeholder' => 'Choisir une famille...',
                'label' => 'Famille',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Missions::class,
        ]);
    }
}
