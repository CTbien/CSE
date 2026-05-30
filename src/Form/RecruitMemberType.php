<?php

namespace App\Form;

use App\Entity\Grade;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use App\Entity\SubGrade;
use Doctrine\ORM\EntityRepository;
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
            ->add('subGrade', EntityType::class, [
                'class' => SubGrade::class,
                'choice_label' => 'name',
                'label' => 'Sous-grade spécifique au club',
                'required' => false,
                'placeholder' => 'Aucun',
                'query_builder' => function (EntityRepository $er) use ($options) {
                    return $er->createQueryBuilder('s')
                        ->where('s.club = :club')
                        ->setParameter('club', $options['club']);
                },
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
            'club' => null,
        ]);
    }
}
