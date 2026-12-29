<?php

namespace App\Form;

use App\Entity\Categorie;
use App\Entity\Materiel;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SearchType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FiltreMaterielType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('motCle', SearchType::class, ['label' => 'Mot-clé', 'required' => false])
            ->add('categorie', EntityType::class, [
                'label' => 'Catégorie',
                'class' => Categorie::class,
                'choice_label' => 'libelle',
                'placeholder' => 'Toutes',
                'required' => false,
            ])
            ->add('etat', ChoiceType::class, [
                'label' => 'État',
                'choices' => Materiel::ETATS,
                'placeholder' => 'Tous',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        // Un filtre ne modifie rien : il passe en GET, sans jeton CSRF
        $resolver->setDefaults(['method' => 'GET', 'csrf_protection' => false]);
    }

    // Sans préfixe, l'URL reste lisible : /materiels?motCle=dell
    public function getBlockPrefix(): string
    {
        return '';
    }
}