<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Exception;

final class ChannelPoolNotFoundException extends \Exception
{
    protected $message = 'ChannelPool not found.';
}
