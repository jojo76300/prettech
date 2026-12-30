<?php

namespace App\Form;

use App\Entity\Categorie;
use App\Entity\Materiel;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MaterielType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('reference', null, ['label' => 'Référence'])
            ->add('nom', null, ['label' => 'Nom'])
            ->add('categorie', EntityType::class, [
                'label' => 'Catégorie',
                'class' => Categorie::class,
                'choice_label' => 'libelle',
                'placeholder' => 'Choisir une catégorie',
            ])
            ->add('etat', ChoiceType::class, ['label' => 'État', 'choices' => Materiel::ETATS])
            ->add('dateAchat', DateType::class, [
                'label' => 'Date d\'achat',
                'input' => 'datetime_immutable',
                'required' => false,
            ])
            // input « string » : Doctrine stocke un DECIMAL sous forme de chaîne
            ->add('valeur', NumberType::class, [
                'label' => 'Valeur (€)',
                'input' => 'string',
                'scale' => 2,
                'html5' => true,
                'required' => false,
            ])
            ->add('description', null, ['label' => 'Description', 'required' => false])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Materiel::class]);
    }
}