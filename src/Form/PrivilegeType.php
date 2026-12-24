<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Area;
use App\Entity\Privilege;
use App\Repository\AreaRepository;
use Doctrine\ORM\QueryBuilder;
use Override;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @template-extends AbstractType<Privilege>
 */
class PrivilegeType extends AbstractType
{
    #[Override]
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('area', EntityType::class, [
                'class' => Area::class,
                'query_builder' => fn (AreaRepository $r): QueryBuilder => $r->createQueryBuilder('a')
                    ->orderBy('a.name'),
                'choice_label' => 'name',
                'label' => 'Bereich',
            ])
            ->add('name')
            ->add('description', options: [
                'label' => 'Beschreibung',
            ])
        ;
    }

    #[Override]
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Privilege::class,
        ]);
    }
}
