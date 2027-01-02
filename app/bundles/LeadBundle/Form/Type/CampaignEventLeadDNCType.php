<?php

declare(strict_types=1);

namespace Mautic\LeadBundle\Form\Type;

use Mautic\CoreBundle\Form\Type\SegmentedControlType;
use Mautic\LeadBundle\Entity\DoNotContact;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\NotBlank;

/**
 * @extends AbstractType<mixed>
 */
final class CampaignEventLeadDNCType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add(
            'channels',
            PreferenceChannelsType::class,
            [
                'label'       => 'mautic.lead.contact.channels',
                'multiple'    => true,
                'required'    => true,
                'constraints' => [
                    new NotBlank(),
                ],
            ]
        );

        $builder->add(
            'reason',
            SegmentedControlType::class,
            [
                'choices'  => [
                    'mautic.lead.do.not.contact_bounced'      => DoNotContact::BOUNCED,
                    'mautic.lead.do.not.contact_unsubscribed' => DoNotContact::UNSUBSCRIBED,
                    'mautic.lead.do.not.contact_manual'       => DoNotContact::MANUAL,
                ],
                'label'      => 'mautic.lead.batch.dnc_reason',
                'required'   => false,
                'placeholder' => 'mautic.core.form.default',
                'label_attr' => ['class' => 'form-label'],
            ]
        );
    }
}
