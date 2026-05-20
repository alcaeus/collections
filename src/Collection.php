<?php

declare(strict_types=1);

namespace Doctrine\Common\Collections;

use ArrayAccess;
use Closure;
use Override;

/**
 * The missing (SPL) Collection/Array/OrderedMap interface.
 *
 * A Collection resembles the nature of a regular PHP array. That is,
 * it is essentially an <b>ordered map</b> that can also be used
 * like a list.
 *
 * A Collection has an internal iterator just like a PHP array. In addition,
 * a Collection can be iterated with external iterators, which is preferable.
 * To use an external iterator simply use the foreach language construct to
 * iterate over the collection (which calls {@link getIterator()} internally) or
 * explicitly retrieve an iterator though {@link getIterator()} which can then be
 * used to iterate over the collection.
 * You can not rely on the internal iterator of the collection being at a certain
 * position unless you explicitly positioned it before. Prefer iteration with
 * external iterators.
 */
interface Collection<TKey: int|string, T> extends ReadableCollection<TKey, T>, ArrayAccess
{
    /**
     * Adds an element at the end of the collection.
     */
    public function add(T $element): void;

    /**
     * Clears the collection, removing all elements.
     */
    public function clear(): void;

    /**
     * Removes the element at the specified index from the collection.
     *
     * @return T|null The removed element or NULL, if the collection did not contain the element.
     */
    public function remove(TKey $key): T|null;

    /**
     * Removes the specified element from the collection, if it is found.
     *
     * @return bool TRUE if this collection contained the specified element, FALSE otherwise.
     */
    public function removeElement(T $element): bool;

    /**
     * Sets an element in the collection at the specified key/index.
     */
    public function set(TKey $key, T $value): void;

    /**
     * @phpstan-param Closure(T):U $func
     *
     * @return Collection<mixed>
     * @phpstan-return Collection<TKey, U>
     *
     * @phpstan-template U
     */
    #[Override]
    public function map<U>(Closure $func): self<TKey, U>;

    /**
     * @phpstan-param Closure(T, TKey):bool $p
     *
     * @return Collection<mixed> A collection with the results of the filter operation.
     * @phpstan-return Collection<TKey, T>
     */
    #[Override]
    public function filter(Closure $p): self<TKey, T>;

    /**
     * @phpstan-param Closure(TKey, T):bool $p
     *
     * @return Collection<mixed>[] An array with two elements. The first element contains the collection
     *                      of elements where the predicate returned TRUE, the second element
     *                      contains the collection of elements where the predicate returned FALSE.
     * @phpstan-return array{0: Collection<TKey, T>, 1: Collection<TKey, T>}
     */
    #[Override]
    public function partition(Closure $p): array;
}
