<?php

declare(strict_types=1);

namespace App\Form;

use Override;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\IsTrue;

/**
 * @template-extends AbstractType<null>
 */
class OrderCardType extends AbstractType
{
    #[Override]
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('confirm', CheckboxType::class, [
                'label' => 'Ich bestätige, dass die angezeigten Daten korrekt sind und möchte einen physischen Vereinsausweis beantragen.',
                'constraints' => [new IsTrue()],
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Beantragen',
            ])
        ;
    }
}
