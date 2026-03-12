<?php

namespace App\Form;

use App\Entity\Goal;
use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class GoalType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $club = $options['club'];

        $builder
            ->add('title', TextType::class, [
                'label' => 'Titre de l\'objectif',
                'attr' => ['placeholder' => 'Ex: Améliorer la VMA'],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => false,
                'attr' => ['rows' => 3],
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'En cours' => 'En cours',
                    'Atteint' => 'Atteint',
                    'Non atteint' => 'Non atteint',
                ],
            ])
            ->add('athlete', EntityType::class, [
                'class' => User::class,
                'choice_label' => function(User $user) {
                    return $user->getFirstName() . ' ' . $user->getLastName();
                },
                'label' => 'Assigner à (Sportif)',
                'placeholder' => 'Choisir un sportif',
                'required' => true,
                'query_builder' => function (UserRepository $er) use ($club) {
                    return $er->createQueryBuilder('u')
                        ->where('u.club = :club')
                        ->setParameter('club', $club)
                        ->orderBy('u.lastName', 'ASC');
                },
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Goal::class,
            'club' => null,
        ]);
    }
}
