<?php

declare(strict_types=1);

namespace Mautic\LeadBundle\Form\Type;

use Mautic\CoreBundle\Form\Type\SegmentedControlType;
use Mautic\PointBundle\Form\Type\GroupListType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;

/**
 * @extends AbstractType<mixed>
 */
final class FormSubmitActionPointsChangeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add(
            'operator',
            SegmentedControlType::class,
            [
                'data'              => $options['data']['operator'] ?? 'plus',
                'required'          => true,
                'label'             => 'mautic.lead.lead.submitaction.operator',
                'label_attr'        => ['class' => 'form-label'],
                'choices'           => [
                    'mautic.lead.lead.submitaction.operator_plus'   => 'plus',
                    'mautic.lead.lead.submitaction.operator_minus'  => 'minus',
                    'mautic.lead.lead.submitaction.operator_times'  => 'times',
                    'mautic.lead.lead.submitaction.operator_divide' => 'divide',
                ],
            ]
        );

        $default = (empty($options['data']['points'])) ? 0 : (int) $options['data']['points'];
        $builder->add(
            'points',
            NumberType::class,
            [
                'label'        => 'mautic.lead.lead.submitaction.points',
                'block_prefix' => 'quantity_stepper',
                'html5'        => true,
                'attr'         => [
                    'digits' => 5,
                    'size'   => 'sm',
                    'step'   => 1,
                ],
                'label_attr' => ['class' => 'form-label'],
                'scale'      => 0,
                'data'       => $default,
            ]
        );

        $builder->add('group', GroupListType::class, [
            'label'            => 'mautic.lead.campaign.event.point_group',
            'label_attr'       => ['class' => 'form-label'],
            'attr'             => [
                'class'    => 'form-control',
                'tooltip'  => 'mautic.lead.campaign.event.point_group.help',
            ],
            'required'         => false,
            'by_reference'     => false,
            'return_entity'    => false,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'lead_submitaction_pointschange';
    }
}
