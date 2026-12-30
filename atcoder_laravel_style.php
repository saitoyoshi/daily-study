<?php

declare(strict_types=1);

// Input: AtCoderの標準入力を読むクラス
// -----------------------------------------------------------------------------
final class AtCoderInput
{
    /** @var list<string> */
    private array $tokens;
    private int $index = 0;

    public function __construct(?string $raw = null)
    {
        $raw ??= (string) file_get_contents('php://stdin');
        $raw = trim($raw);
        $this->tokens = $raw === ''
            ? []
            : (preg_split('/\s+/', $raw) ?: []);
    }

    public function hasNext(): bool
    {
        return isset($this->tokens[$this->index]);
    }

    public function nextString(): string
    {
        if (!$this->hasNext()) {
            throw new RuntimeException('入力データが不足しています。');
        }

        return $this->tokens[$this->index++];
    }

    public function nextInt(): int
    {
        return (int) $this->nextString();
    }

    public function nextFloat(): float
    {
        return (float) $this->nextString();
    }

    /** @return list<int> */
    public function nextIntArray(int $length): array
    {
        $result = [];
        for ($i = 0; $i < $length; $i++) {
            $result[] = $this->nextInt();
        }
        return $result;
    }

    /** @return list<string> */
    public function nextStringArray(int $length): array
    {
        $result = [];
        for ($i = 0; $i < $length; $i++) {
            $result[] = $this->nextString();
        }
        return $result;
    }

    /** @return list<list<int>> */
    public function nextIntMatrix(int $height, int $width): array
    {
        $matrix = [];
        for ($i = 0; $i < $height; $i++) {
            $matrix[] = $this->nextIntArray($width);
        }
        return $matrix;
    }

    public function remaining(): int
    {
        return count($this->tokens) - $this->index;
    }
}

// -----------------------------------------------------------------------------
// Controller: 各問題の処理をまとめる基底クラス
// -----------------------------------------------------------------------------
abstract class Controller
{
    public function __construct(protected AtCoderInput $input = new AtCoderInput())
    {
    }

    abstract public function handle(): void;
}

// -----------------------------------------------------------------------------
// Collection: Laravelの collect() / Collection を参考にした配列操作クラス
// -----------------------------------------------------------------------------
final class Collection implements ArrayAccess, Countable, IteratorAggregate, JsonSerializable
{
    /** @var array<array-key, mixed> */
    private array $items;

    /** @param iterable<array-key, mixed> $items */
    public function __construct(iterable $items = [])
    {
        $this->items = is_array($items) ? $items : iterator_to_array($items);
    }

    /** @return array<array-key, mixed> */
    public function all(): array
    {
        return $this->items;
    }

    /** @return array<array-key, mixed> */
    public function toArray(): array
    {
        $convert = static function (mixed $value) use (&$convert): mixed {
            if ($value instanceof self) {
                return $value->toArray();
            }
            if (is_array($value)) {
                foreach ($value as $key => $item) {
                    $value[$key] = $convert($item);
                }
            }
            return $value;
        };

        return $convert($this->items);
    }

    public function count(): int
    {
        return count($this->items);
    }

    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->items);
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }

    public function isEmpty(): bool
    {
        return $this->items === [];
    }

    public function isNotEmpty(): bool
    {
        return !$this->isEmpty();
    }

    public function get(int|string $key, mixed $default = null): mixed
    {
        return array_key_exists($key, $this->items) ? $this->items[$key] : value($default);
    }

    public function has(int|string $key): bool
    {
        return array_key_exists($key, $this->items);
    }

    public function first(?callable $callback = null, mixed $default = null): mixed
    {
        if ($callback === null) {
            foreach ($this->items as $item) {
                return $item;
            }
            return value($default);
        }

        foreach ($this->items as $key => $item) {
            if ($callback($item, $key)) {
                return $item;
            }
        }
        return value($default);
    }

    public function last(?callable $callback = null, mixed $default = null): mixed
    {
        if ($callback === null) {
            if ($this->items === []) {
                return value($default);
            }
            return end($this->items);
        }

        foreach (array_reverse($this->items, true) as $key => $item) {
            if ($callback($item, $key)) {
                return $item;
            }
        }
        return value($default);
    }

    public function map(callable $callback): self
    {
        $result = [];
        foreach ($this->items as $key => $item) {
            $result[$key] = $callback($item, $key);
        }
        return new self($result);
    }

    public function flatMap(callable $callback): self
    {
        $result = [];
        foreach ($this->items as $key => $item) {
            $mapped = $callback($item, $key);
            if ($mapped instanceof self) {
                $mapped = $mapped->all();
            }
            if (is_iterable($mapped)) {
                foreach ($mapped as $mappedItem) {
                    $result[] = $mappedItem;
                }
            } else {
                $result[] = $mapped;
            }
        }
        return new self($result);
    }

    public function filter(?callable $callback = null): self
    {
        return new self(array_filter($this->items, $callback, ARRAY_FILTER_USE_BOTH));
    }

    public function reject(callable $callback): self
    {
        return $this->filter(static fn(mixed $item, int|string $key): bool => !$callback($item, $key));
    }

    public function each(callable $callback): self
    {
        foreach ($this->items as $key => $item) {
            if ($callback($item, $key) === false) {
                break;
            }
        }
        return $this;
    }

    public function reduce(callable $callback, mixed $initial = null): mixed
    {
        $result = $initial;
        foreach ($this->items as $key => $item) {
            $result = $callback($result, $item, $key);
        }
        return $result;
    }

    public function sum(callable|string|null $callback = null): int|float
    {
        $sum = 0;
        foreach ($this->items as $key => $item) {
            $value = match (true) {
                is_callable($callback) => $callback($item, $key),
                is_string($callback) => data_get($item, $callback),
                default => $item,
            };
            $sum += is_numeric($value) ? $value : 0;
        }
        return $sum;
    }

    public function avg(callable|string|null $callback = null): int|float|null
    {
        return $this->isEmpty() ? null : $this->sum($callback) / $this->count();
    }

    public function min(callable|string|null $callback = null): mixed
    {
        $values = $this->project($callback);
        return $values === [] ? null : min($values);
    }

    public function max(callable|string|null $callback = null): mixed
    {
        $values = $this->project($callback);
        return $values === [] ? null : max($values);
    }

    /** @return list<mixed> */
    private function project(callable|string|null $callback): array
    {
        $values = [];
        foreach ($this->items as $key => $item) {
            $values[] = match (true) {
                is_callable($callback) => $callback($item, $key),
                is_string($callback) => data_get($item, $callback),
                default => $item,
            };
        }
        return $values;
    }

    public function contains(mixed $value, mixed $expected = null): bool
    {
        if (is_callable($value) && func_num_args() === 1) {
            foreach ($this->items as $key => $item) {
                if ($value($item, $key)) {
                    return true;
                }
            }
            return false;
        }

        if (func_num_args() >= 2) {
            foreach ($this->items as $item) {
                if (data_get($item, (string) $value) == $expected) {
                    return true;
                }
            }
            return false;
        }

        return in_array($value, $this->items, false);
    }

    public function containsStrict(mixed $value): bool
    {
        return in_array($value, $this->items, true);
    }

    public function values(): self
    {
        return new self(array_values($this->items));
    }

    public function keys(): self
    {
        return new self(array_keys($this->items));
    }

    public function pluck(string|int $value, string|int|null $key = null): self
    {
        $result = [];
        foreach ($this->items as $item) {
            $itemValue = data_get($item, (string) $value);
            if ($key === null) {
                $result[] = $itemValue;
            } else {
                $itemKey = data_get($item, (string) $key);
                if (is_int($itemKey) || is_string($itemKey)) {
                    $result[$itemKey] = $itemValue;
                }
            }
        }
        return new self($result);
    }

    public function keyBy(callable|string $keyBy): self
    {
        $result = [];
        foreach ($this->items as $key => $item) {
            $newKey = is_callable($keyBy) ? $keyBy($item, $key) : data_get($item, $keyBy);
            if (is_int($newKey) || is_string($newKey)) {
                $result[$newKey] = $item;
            }
        }
        return new self($result);
    }

    public function groupBy(callable|string $groupBy): self
    {
        $groups = [];
        foreach ($this->items as $key => $item) {
            $groupKey = is_callable($groupBy) ? $groupBy($item, $key) : data_get($item, $groupBy);
            if (!is_int($groupKey) && !is_string($groupKey)) {
                $groupKey = (string) $groupKey;
            }
            $groups[$groupKey][] = $item;
        }

        foreach ($groups as $key => $items) {
            $groups[$key] = new self($items);
        }
        return new self($groups);
    }

    public function unique(callable|string|null $key = null): self
    {
        $result = [];
        $seen = [];
        foreach ($this->items as $index => $item) {
            $value = match (true) {
                is_callable($key) => $key($item, $index),
                is_string($key) => data_get($item, $key),
                default => $item,
            };
            if (!in_array($value, $seen, true)) {
                $seen[] = $value;
                $result[$index] = $item;
            }
        }
        return new self($result);
    }

    public function where(string $key, mixed $operator, mixed $value = null): self
    {
        if (func_num_args() === 2) {
            $value = $operator;
            $operator = '==';
        }

        return $this->filter(static function (mixed $item) use ($key, $operator, $value): bool {
            $actual = data_get($item, $key);
            return match ($operator) {
                '=', '==' => $actual == $value,
                '===', 'is' => $actual === $value,
                '!=', '<>' => $actual != $value,
                '!==' => $actual !== $value,
                '>' => $actual > $value,
                '>=' => $actual >= $value,
                '<' => $actual < $value,
                '<=' => $actual <= $value,
                default => throw new InvalidArgumentException("未対応の比較演算子: {$operator}"),
            };
        });
    }

    public function whereIn(string $key, array $values): self
    {
        return $this->filter(static fn(mixed $item): bool => in_array(data_get($item, $key), $values, false));
    }

    public function whereNotIn(string $key, array $values): self
    {
        return $this->filter(static fn(mixed $item): bool => !in_array(data_get($item, $key), $values, false));
    }

    public function whereNull(string $key): self
    {
        return $this->filter(static fn(mixed $item): bool => data_get($item, $key) === null);
    }

    public function whereNotNull(string $key): self
    {
        return $this->filter(static fn(mixed $item): bool => data_get($item, $key) !== null);
    }

    public function sort(): self
    {
        $items = $this->items;
        asort($items);
        return new self($items);
    }

    public function sortDesc(): self
    {
        $items = $this->items;
        arsort($items);
        return new self($items);
    }

    public function sortBy(callable|string $callback, int $options = SORT_REGULAR): self
    {
        $items = $this->items;
        // キーを保ったまま、比較用の値と元データを組にしてソートする。
        $decorated = [];
        foreach ($items as $key => $item) {
            $decorated[] = ['key' => $key, 'item' => $item, 'sort' => is_callable($callback) ? $callback($item, $key) : data_get($item, $callback)];
        }
        usort($decorated, static function (array $a, array $b) use ($options): int {
            return match ($options) {
                SORT_NUMERIC => (float) $a['sort'] <=> (float) $b['sort'],
                SORT_STRING, SORT_FLAG_CASE => strcasecmp((string) $a['sort'], (string) $b['sort']),
                default => $a['sort'] <=> $b['sort'],
            };
        });
        $sorted = [];
        foreach ($decorated as $entry) {
            $sorted[$entry['key']] = $entry['item'];
        }
        return new self($sorted);
    }

    public function sortByDesc(callable|string $callback, int $options = SORT_REGULAR): self
    {
        return $this->sortBy($callback, $options)->reverse();
    }

    public function reverse(): self
    {
        return new self(array_reverse($this->items, true));
    }

    public function slice(int $offset, ?int $length = null): self
    {
        return new self(array_slice($this->items, $offset, $length, true));
    }

    public function take(int $limit): self
    {
        return $limit < 0
            ? new self(array_slice($this->items, $limit, null, true))
            : $this->slice(0, $limit);
    }

    public function skip(int $count): self
    {
        return $this->slice(max(0, $count));
    }

    /** @return self<array-key, self> */
    public function chunk(int $size): self
    {
        if ($size <= 0) {
            throw new InvalidArgumentException('chunkのサイズは1以上にしてください。');
        }
        return new self(array_map(static fn(array $chunk): self => new self($chunk), array_chunk($this->items, $size)));
    }

    public function flatten(int $depth = PHP_INT_MAX): self
    {
        $result = [];
        $flatten = static function (iterable $items, int $remaining) use (&$flatten, &$result): void {
            foreach ($items as $item) {
                if ($remaining > 0 && (is_array($item) || $item instanceof self)) {
                    $nested = $item instanceof self ? $item->all() : $item;
                    $flatten($nested, $remaining - 1);
                } else {
                    $result[] = $item;
                }
            }
        };
        $flatten($this->items, $depth);
        return new self($result);
    }

    public function implode(string $valueOrGlue, ?string $glue = null): string
    {
        if ($glue === null) {
            return implode($valueOrGlue, array_map(static fn(mixed $item): string => (string) $item, $this->items));
        }
        return implode($glue, array_map(
            static fn(mixed $item): string => (string) data_get($item, $valueOrGlue, ''),
            $this->items
        ));
    }

    public function join(string $glue, ?string $finalGlue = null): string
    {
        $values = array_map(static fn(mixed $item): string => (string) $item, array_values($this->items));
        $count = count($values);
        if ($finalGlue !== null && $count > 1) {
            return implode($glue, array_slice($values, 0, -1)) . $finalGlue . $values[$count - 1];
        }
        return implode($glue, $values);
    }

    public function merge(iterable $items): self
    {
        $other = $items instanceof self ? $items->all() : (is_array($items) ? $items : iterator_to_array($items));
        return new self(array_merge($this->items, $other));
    }

    public function concat(iterable $items): self
    {
        $result = $this->items;
        foreach ($items as $item) {
            $result[] = $item;
        }
        return new self($result);
    }

    public function zip(iterable ...$arrays): self
    {
        $columns = [$this->items];
        foreach ($arrays as $array) {
            $columns[] = is_array($array) ? array_values($array) : array_values(iterator_to_array($array));
        }
        $columns = array_map('array_values', $columns);
        $length = min(array_map('count', $columns));
        $rows = [];
        for ($i = 0; $i < $length; $i++) {
            $row = [];
            foreach ($columns as $column) {
                $row[] = $column[$i];
            }
            $rows[] = new self($row);
        }
        return new self($rows);
    }

    public function push(mixed ...$values): self
    {
        foreach ($values as $value) {
            $this->items[] = $value;
        }
        return $this;
    }

    public function pop(): mixed
    {
        return array_pop($this->items);
    }

    public function shift(): mixed
    {
        return array_shift($this->items);
    }

    public function put(int|string $key, mixed $value): self
    {
        $this->items[$key] = $value;
        return $this;
    }

    public function forget(int|string ...$keys): self
    {
        foreach ($keys as $key) {
            unset($this->items[$key]);
        }
        return $this;
    }

    public function only(array $keys): self
    {
        return new self(array_intersect_key($this->items, array_flip($keys)));
    }

    public function except(array $keys): self
    {
        return new self(array_diff_key($this->items, array_flip($keys)));
    }

    public function flip(): self
    {
        return new self(array_flip($this->items));
    }

    public function combine(iterable $values): self
    {
        $values = is_array($values) ? array_values($values) : array_values(iterator_to_array($values));
        return new self(array_combine(array_values($this->items), $values) ?: []);
    }

    public function offsetExists(mixed $offset): bool
    {
        return isset($this->items[$offset]);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->items[$offset] ?? null;
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        if ($offset === null) {
            $this->items[] = $value;
        } else {
            $this->items[$offset] = $value;
        }
    }

    public function offsetUnset(mixed $offset): void
    {
        unset($this->items[$offset]);
    }
}

// -----------------------------------------------------------------------------
// Str: LaravelのIlluminate\Support\Strを参考にした文字列ヘルパー
// -----------------------------------------------------------------------------
final class Str
{
    public static function contains(string $haystack, string|array $needles): bool
    {
        foreach ((array) $needles as $needle) {
            if ($needle !== '' && str_contains($haystack, $needle)) {
                return true;
            }
        }
        return false;
    }

    public static function startsWith(string $value, string|array $needles): bool
    {
        foreach ((array) $needles as $needle) {
            if ($needle === '' || str_starts_with($value, $needle)) {
                return true;
            }
        }
        return false;
    }

    public static function endsWith(string $value, string|array $needles): bool
    {
        foreach ((array) $needles as $needle) {
            if ($needle === '' || str_ends_with($value, $needle)) {
                return true;
            }
        }
        return false;
    }

    public static function length(string $value): int
    {
        return function_exists('mb_strlen') ? mb_strlen($value) : strlen($value);
    }

    public static function lower(string $value): string
    {
        return function_exists('mb_strtolower') ? mb_strtolower($value) : strtolower($value);
    }

    public static function upper(string $value): string
    {
        return function_exists('mb_strtoupper') ? mb_strtoupper($value) : strtoupper($value);
    }

    public static function title(string $value): string
    {
        return ucwords(self::lower($value));
    }

    public static function substr(string $value, int $start, ?int $length = null): string
    {
        return function_exists('mb_substr')
            ? mb_substr($value, $start, $length, 'UTF-8')
            : substr($value, $start, $length);
    }

    public static function replace(string|array $search, string|array $replace, string $subject): string
    {
        return str_replace($search, $replace, $subject);
    }

    public static function before(string $subject, string $search): string
    {
        if ($search === '' || !str_contains($subject, $search)) {
            return $subject;
        }
        return explode($search, $subject, 2)[0];
    }

    public static function after(string $subject, string $search): string
    {
        if ($search === '' || !str_contains($subject, $search)) {
            return $subject;
        }
        return explode($search, $subject, 2)[1];
    }

    public static function limit(string $value, int $limit = 100, string $end = '...'): string
    {
        return self::length($value) <= $limit
            ? $value
            : self::substr($value, 0, $limit) . $end;
    }

    public static function repeat(string $value, int $times): string
    {
        return str_repeat($value, max(0, $times));
    }

    public static function padLeft(string $value, int $length, string $pad = ' '): string
    {
        return str_pad($value, $length, $pad, STR_PAD_LEFT);
    }

    public static function padRight(string $value, int $length, string $pad = ' '): string
    {
        return str_pad($value, $length, $pad, STR_PAD_RIGHT);
    }

    public static function snake(string $value, string $delimiter = '_'): string
    {
        $value = preg_replace('/([a-z0-9])([A-Z])/', '$1 $2', $value) ?? $value;
        $value = strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9]+/', $delimiter, $value) ?? $value;
        return trim($value, $delimiter);
    }

    public static function kebab(string $value): string
    {
        return self::snake($value, '-');
    }

    public static function camel(string $value): string
    {
        return lcfirst(str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $value))));
    }

    public static function studly(string $value): string
    {
        return str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $value)));
    }

    public static function is(string $pattern, string $value): bool
    {
        $quoted = preg_quote($pattern, '/');
        $regex = '/^' . str_replace('\\*', '.*', $quoted) . '$/u';
        return (bool) preg_match($regex, $value);
    }

    public static function words(string $value, int $words = 100, string $end = '...'): string
    {
        $parts = preg_split('/\s+/u', trim($value)) ?: [];
        return count($parts) <= $words ? $value : implode(' ', array_slice($parts, 0, $words)) . $end;
    }
}

// -----------------------------------------------------------------------------
// Arr: LaravelのIlluminate\Support\Arrを参考にした配列ヘルパー
// -----------------------------------------------------------------------------
final class Arr
{
    public static function get(array $array, string|int|null $key, mixed $default = null): mixed
    {
        if ($key === null) {
            return $array;
        }
        if (array_key_exists($key, $array)) {
            return $array[$key];
        }
        foreach (explode('.', (string) $key) as $segment) {
            if (is_array($array) && array_key_exists($segment, $array)) {
                $array = $array[$segment];
            } else {
                return value($default);
            }
        }
        return $array;
    }

    public static function has(array $array, string|int|array $keys): bool
    {
        foreach ((array) $keys as $key) {
            $segments = explode('.', (string) $key);
            $target = $array;
            foreach ($segments as $segment) {
                if (!is_array($target) || !array_key_exists($segment, $target)) {
                    return false;
                }
                $target = $target[$segment];
            }
        }
        return true;
    }

    public static function set(array &$array, string|int|null $key, mixed $value): void
    {
        if ($key === null) {
            $array = $value;
            return;
        }
        $segments = explode('.', (string) $key);
        $target =& $array;
        foreach ($segments as $segment) {
            if (!isset($target[$segment]) || !is_array($target[$segment])) {
                $target[$segment] = [];
            }
            $target =& $target[$segment];
        }
        $target = $value;
    }

    public static function only(array $array, array $keys): array
    {
        return array_intersect_key($array, array_flip($keys));
    }

    public static function except(array $array, array $keys): array
    {
        return array_diff_key($array, array_flip($keys));
    }

    public static function first(array $array, ?callable $callback = null, mixed $default = null): mixed
    {
        foreach ($array as $key => $value) {
            if ($callback === null || $callback($value, $key)) {
                return $value;
            }
        }
        return value($default);
    }

    public static function last(array $array, ?callable $callback = null, mixed $default = null): mixed
    {
        foreach (array_reverse($array, true) as $key => $value) {
            if ($callback === null || $callback($value, $key)) {
                return $value;
            }
        }
        return value($default);
    }

    public static function pluck(array $array, string|int $value, string|int|null $key = null): array
    {
        return collect($array)->pluck($value, $key)->all();
    }

    public static function flatten(array $array, int $depth = PHP_INT_MAX): array
    {
        return collect($array)->flatten($depth)->all();
    }
}

// -----------------------------------------------------------------------------
// Laravel風グローバルヘルパー
// -----------------------------------------------------------------------------
function collect(iterable $value = []): Collection
{
    return new Collection($value);
}

function data_get(mixed $target, string|int|null $key, mixed $default = null): mixed
{
    if ($key === null) {
        return $target;
    }

    foreach (explode('.', (string) $key) as $segment) {
        if (is_array($target) && array_key_exists($segment, $target)) {
            $target = $target[$segment];
        } elseif ($target instanceof ArrayAccess && $target->offsetExists($segment)) {
            $target = $target[$segment];
        } elseif (is_object($target) && isset($target->{$segment})) {
            $target = $target->{$segment};
        } else {
            return value($default);
        }
    }

    return $target;
}

function data_set(array|object &$target, string|int|null $key, mixed $value): array|object
{
    if ($key === null) {
        $target = $value;
        return $target;
    }

    $segments = explode('.', (string) $key);
    $last = array_pop($segments);
    $current =& $target;
    foreach ($segments as $segment) {
        if (is_array($current)) {
            if (!isset($current[$segment]) || (!is_array($current[$segment]) && !is_object($current[$segment]))) {
                $current[$segment] = [];
            }
            $current =& $current[$segment];
        } elseif (is_object($current)) {
            if (!isset($current->{$segment}) || (!is_array($current->{$segment}) && !is_object($current->{$segment}))) {
                $current->{$segment} = [];
            }
            $current =& $current->{$segment};
        }
    }

    if (is_array($current)) {
        $current[$last] = $value;
    } elseif (is_object($current)) {
        $current->{$last} = $value;
    }
    return $target;
}

function value(mixed $value, mixed ...$args): mixed
{
    return $value instanceof Closure ? $value(...$args) : $value;
}

function blank(mixed $value): bool
{
    if ($value === null) {
        return true;
    }
    if (is_string($value)) {
        return trim($value) === '';
    }
    if (is_array($value) || $value instanceof Countable) {
        return count($value) === 0;
    }
    return false;
}

function filled(mixed $value): bool
{
    return !blank($value);
}

// -----------------------------------------------------------------------------
// 問題ごとのコードを書く場所
// -----------------------------------------------------------------------------
final class SolutionController extends Controller
{
    public function handle(): void
    {
        // ここを今回の問題の解答に書き換える。
        // 初期状態はA+B問題のサンプル。
        $a = $this->input->nextInt();
        $b = $this->input->nextInt();
        echo ($a + $b) . PHP_EOL;

        // Laravel風 Collection の例:
        // $n = $this->input->nextInt();
        // $numbers = collect($this->input->nextIntArray($n));
        // $answer = $numbers->filter(fn (int $x): bool => $x % 2 === 0)->sum();
        // echo $answer . PHP_EOL;
    }
}

(new SolutionController())->handle();
