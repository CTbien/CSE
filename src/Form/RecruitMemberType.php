<?php

namespace App\Form;

use App\Entity\Grade;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RecruitMemberType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('grade', EntityType::class, [
                'class' => Grade::class,
                'choice_label' => 'name',
                'label' => 'Quel grade lui donner ? (Administration, Entraîneur, Adhérent)',
                'placeholder' => 'Choisir un grade',
                'required' => true,
            ])
            ->add('clubRole', TextType::class, [
                'label' => 'Rôle interne dans le club (ex: Trésorier, Head Coach)',
                'required' => false,
                'attr' => ['placeholder' => 'Optionnel'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
