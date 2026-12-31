<?php

namespace App\Form;

use App\Entity\Event;
use App\Entity\Family;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EventType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', null, [
                'label' => "Titre de l'événement",
                'attr' => ['placeholder' => 'Ex: Rendez-vous pédiatre, Anniversaire...'],
            ])
            ->add('eventDate', DateTimeType::class, [
                'label' => 'Date et heure',
                'widget' => 'single_text',
                'data' => new \DateTimeImmutable('+1 day 10:00'),
            ])
            ->add('category', ChoiceType::class, [
                'label' => 'Catégorie',
                'choices' => [
                    'Anniversaire' => 'Anniversaire',
                    'Santé & Médical' => 'Santé & Médical',
                    'École & Études' => 'École & Études',
                    'Facture & Administratif' => 'Facture & Administratif',
                    'Fête & Sortie familiale' => 'Fête & Sortie familiale',
                    'Autre' => 'Autre',
                ],
            ])
            ->add('family', EntityType::class, [
                'class' => Family::class,
                'choice_label' => function (Family $family): string {
                    return $family->getFirstname() . ' ' . $family->getLastname();
                },
                'placeholder' => 'Toute la famille',
                'required' => false,
                'label' => 'Membre concerné',
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Notes / Lieu (optionnel)',
                'required' => false,
                'attr' => ['rows' => 3, 'placeholder' => 'Adresse, documents à apporter...'],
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
