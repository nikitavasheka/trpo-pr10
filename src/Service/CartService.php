<?php
namespace App\Service;
use App\Repository\ProductRepository;
use InvalidArgumentException;

class CartService
{
    private array $cart;
    public function __construct(private ProductRepository $repository, ?array &$cart)
    {
        $cart ??= [];
        $this->cart =& $cart;
    }
    private function check(int $id, int $quantity): void
    {
        if (!$this->repository->find($id)) throw new InvalidArgumentException('Товар не найден.');
        if ($quantity < 1 || $quantity > 9999) throw new InvalidArgumentException('Количество должно быть целым числом от 1 до 9999.');
    }
    public function add(int $id): void
    {
        $this->set($id, ($this->cart[$id] ?? 0) + 1);
    }
    public function set(int $id, int $quantity): void
    {
        $this->check($id, $quantity);
        $this->cart[$id] = $quantity;
    }
    public function remove(int $id): void
    {
        $this->check($id, 1);
        unset($this->cart[$id]);
    }
    public function clear(): void { $this->cart = []; }
    public function count(): int { return array_sum($this->cart); }
    public function items(): array { return $this->cart; }
    public function summary(): array
    {
        $lines = [];
        $total = 0;
        foreach ($this->cart as $id => $quantity) {
            $product = $this->repository->find($id);
            if (!$product) continue;
            $subtotal = round($product->price * $quantity, 2);
            $lines[] = ['product'=>$product, 'quantity'=>$quantity, 'subtotal'=>$subtotal];
            $total += $subtotal;
        }
        return ['lines'=>$lines, 'total'=>round($total, 2)];
    }
}
