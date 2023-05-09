<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Admin\Menu;

use Knp\Menu\ItemInterface;

class ItemNameCollection
{
    /**
     * @var string[]
     */
    private $names;

    /** * @param string[] $names */
    public function __construct(array $names)
    {
        $this->names = $names;
    }

    public function moveToAfter(string $value, string $after): self
    {
        return $this->remove($value)->insertAfter($value, $after);
    }

    private function remove(string $value): self
    {
        $key = array_search($value, $this->names, true);

        if ($key !== false) {
            unset($this->names[$key]);
        }

        return new self(array_values($this->names));
    }

    private function insertAfter(string $value, string $after): self
    {
        $pos = array_search($after, $this->names, true) + 1;

        $nameWithValueInserted = array_merge(
            array_slice($this->names, 0, $pos),
            [$value],
            array_slice($this->names, $pos)
        );

        return new self(array_values($nameWithValueInserted));
    }

    /**
     * @return string[]
     */
    public function toArray(): array
    {
        return $this->names;
    }

    public static function fromItem(ItemInterface $items): self
    {
        foreach ($items as $childrens) {
            $names[] = $childrens->getName();
        }

        return new self($names);
    }
}
