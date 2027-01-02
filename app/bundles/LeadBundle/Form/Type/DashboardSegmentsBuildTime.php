<?php

declare(strict_types=1);

namespace Mautic\LeadBundle\Form\Type;

use Mautic\CoreBundle\Form\Type\SegmentedControlType;
use Mautic\LeadBundle\Model\ListModel;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;

/**
 * @extends AbstractType<mixed>
 */
final class DashboardSegmentsBuildTime extends AbstractType
{
    public function __construct(
        private readonly ListModel $segmentModel,
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add(
            'order',
            SegmentedControlType::class,
            [
                'label'             => 'mautic.core.order',
                'choices'           => [
                    'mautic.widget.segments.build.time.shortest' => 'ASC',
                    'mautic.widget.segments.build.time.longest'  => 'DESC',
                ],
                'label_attr' => ['class' => 'form-label'],
                'empty_data' => '',
                'required'   => false,
                'placeholder' => 'mautic.core.form.default',
            ]
        );

        $lists    = $this->segmentModel->getUserLists();
        $segments = [];
        foreach ($lists as $list) {
            $segments[$list['name']] = $list['id'];
        }

        $builder->add(
            'segments',
            ChoiceType::class,
            [
            'label'             => 'mautic.lead.list.filter',
            'multiple'          => true,
            'choices'           => $segments,
            'label_attr'        => ['class' => 'form-label'],
            'attr'              => ['class' => 'form-control'],
            'required'          => false,
        ]
        );
    }
}
