<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Privilege;
use Override;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @template-extends AbstractType<PrivilegesGrantDTO>
 */
class PrivilegesGrantType extends AbstractType
{
    #[Override]
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('privileges', EntityType::class, [
                'class' => Privilege::class,
                'choices' => $options['choices'],
                'choice_label' => 'displayName',
                'multiple' => true,
                'expanded' => true,
                'label' => 'Neue Berechtigungen',
            ])
        ;
    }

    #[Override]
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PrivilegesGrantDTO::class,
            'choices' => [],
        ]);
    }
}
