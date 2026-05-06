<?php
class Product{
    public int $price;
    public string $name;
     function __construct(int $price,string $name){
        $this->price = $price;
        $this->name = $name;
     }
};
class Cart{
    private array $items = [];
    function addItem(Product $product,int $quantity){
        $this->items[]=[
            'product'=>$product,
            'quantity'=>$quantity
        ];
    }
    function getTotal(){
        $total = 0;
        foreach ($this->items as $item){
            $price = $item['product']->price;
            $quantity=$item['quantity'];

            $total += $price * $quantity;

        }
        return $total;
    }
    function printReceipt(){
        foreach($this->items as $item){
            $name = $item['product']->name;
            $price=$item['product']->price;
            $quantity=$item['quantity'];
            $total= $price*$quantity;


             echo "$name - $quantity x $price = $total \n ";
        }
        echo "Total : " . $this->getTotal();
    }
    
};
$cart = new Cart();
$product1 = new Product(200,"Books");
$product2 = new Product(200,"Pen");
$cart -> addItem($product1,400);
$cart ->addItem($product2,100);
$cart -> printReceipt();

?>