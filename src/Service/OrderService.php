<?php
namespace App\Service;
use App\Model\OrderData;
use App\Repository\OrderRepository;

class OrderService
{
    public function __construct(private OrderRepository $repository) {}
    public function create(OrderData $data, array $summary, array $method): array
    {
        if (!$summary['lines']) throw new \RuntimeException('Корзина пуста.');
        $items = [];
        foreach ($summary['lines'] as $line) {
            $p = $line['product'];
            $items[] = ['product_id'=>$p->id, 'name'=>$p->name, 'price'=>$p->price, 'quantity'=>$line['quantity'], 'subtotal'=>$line['subtotal']];
        }
        return $this->repository->save([
            'name'=>$data->name, 'email'=>$data->email, 'delivery'=>$data->delivery,
            'delivery_title'=>$method['title'], 'address'=>$data->address, 'comment'=>$data->comment,
            'items'=>$items, 'subtotal'=>$summary['total'], 'delivery_price'=>$method['price'],
            'total'=>round($summary['total']+$method['price'],2), 'created_at'=>date(DATE_ATOM)
        ]);
    }
}
