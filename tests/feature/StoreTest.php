<?php

namespace Tests\Feature;

use App\Database\Seeds\ProdutosSeeder;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class StoreTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate   = true;
    protected $namespace = 'App';
    protected $seed      = ProdutosSeeder::class;

    public function testHomePageLoadsProducts(): void
    {
        $result = $this->get('/');

        $result->assertOK();
        $result->assertSee('USE TRECHOS.');
        $result->assertSee('Camiseta Favela Trechos');
    }

    public function testProductsCatalogLoads(): void
    {
        $result = $this->get('produtos');

        $result->assertOK();
        $result->assertSee('Nossos Produtos');
        $result->assertSee('Moletom Trechos Minimal');
        $result->assertSee('Camiseta Ronin Trechos');
    }

    public function testProductDetailLoadsAndMissingReturns404(): void
    {
        $result = $this->get('produto/1');

        $result->assertOK();
        $result->assertSee('Camiseta Favela Trechos');

        $this->expectException(PageNotFoundException::class);
        $this->get('produto/999999');
    }

    public function testCartAddIncreaseDecreaseRemoveFlow(): void
    {
        $add = $this->get('carrinho/adicionar/1');
        $add->assertRedirectTo(site_url('carrinho'));

        $cart = $this->withSession(session()->get())->get('carrinho');
        $cart->assertOK();
        $cart->assertSee('Camiseta Favela Trechos');
        $cart->assertSee('Subtotal: R$ 119,90');

        $inc = $this->withSession(session()->get())->get('carrinho/aumentar/1');
        $inc->assertRedirectTo(site_url('carrinho'));

        $cart2 = $this->withSession(session()->get())->get('carrinho');
        $cart2->assertOK();
        $cart2->assertSee('Subtotal: R$ 239,80');

        $clear = $this->withSession(session()->get())->get('carrinho/limpar');
        $clear->assertRedirectTo(site_url('carrinho'));
    }

    public function testCheckoutPageLoads(): void
    {
        $result = $this->get('checkout');

        $result->assertOK();
        $result->assertSee('Finalização de Compra');
    }
}
