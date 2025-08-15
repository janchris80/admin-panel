<?php

namespace Core;

class Collection implements \IteratorAggregate, \ArrayAccess, \Countable
{
    protected $items = [];

    public function __construct(array $items = [])
    {
        $this->items = $items;
    }

    /**
     * Get all items in the collection.
     */
    public function all(): array
    {
        return $this->items;
    }

    /**
     * Apply a callback to each item and return a new collection.
     */
    public function map(callable $callback): self
    {
        return new static(array_map($callback, $this->items));
    }

    /**
     * Filter items using a callback.
     */
    public function filter(callable $callback): self
    {
        return new static(array_filter($this->items, $callback, ARRAY_FILTER_USE_BOTH));
    }

    /**
     * Get a single column of items.
     */
    public function pluck(string $key): self
    {
        return new static(array_column($this->items, $key));
    }

    /**
     * Get the first item in the collection.
     */
    public function first()
    {
        return $this->items[0] ?? null;
    }

    /**
     * Convert the collection to an array.
     */
    public function toArray(): array
    {
        return $this->items;
    }

    /**
     * Count the number of items in the collection.
     */
    public function count(): int
    {
        return count($this->items);
    }

    /**
     * Support foreach iteration.
     */
    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator($this->items);
    }

    /**
     * Check if an offset exists (ArrayAccess).
     */
    public function offsetExists($offset): bool
    {
        return isset($this->items[$offset]);
    }

    /**
     * Get an item at a given offset (ArrayAccess).
     */
    public function offsetGet($offset): mixed
    {
        return $this->items[$offset] ?? null;
    }

    /**
     * Set an item at a given offset (ArrayAccess).
     */
    public function offsetSet($offset, $value): void
    {
        if ($offset === null) {
            $this->items[] = $value;
        } else {
            $this->items[$offset] = $value;
        }
    }

    /**
     * Unset an item at a given offset (ArrayAccess).
     */
    public function offsetUnset($offset): void
    {
        unset($this->items[$offset]);
    }
}
