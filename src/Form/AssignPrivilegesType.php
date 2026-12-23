<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\QueryBuilder;
use Override;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @template-extends AbstractType<AssignPrivilegesDTO>
 */
class AssignPrivilegesType extends AbstractType
{
    #[Override]
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('users', EntityType::class, [
                'class' => User::class,
                'query_builder' => fn (UserRepository $r): QueryBuilder => $r->createQueryBuilder('u')
                    ->orderBy('u.displayName'),
                'choice_label' => 'displayName',
                'multiple' => true,
                'expanded' => true,
                'label' => 'Eingewiesene Personen',
            ])
        ;
    }

    #[Override]
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => AssignPrivilegesDTO::class,
        ]);
    }
}
