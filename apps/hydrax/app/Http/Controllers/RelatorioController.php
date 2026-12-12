<?php

namespace App\Http\Controllers;

use App\Models\ProdutoFornecedor;
use App\Models\Usuario;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RelatorioController extends Controller
{
    // Mantém o formato consumido pela view, mas deixa itens e relações fora da memória.
    public function comprasPorUsuario()
    {
        $inicio = now()->subMonths(5)->startOfMonth();
        $contagens = DB::table('carrinhos')
            ->select('id_usuarios', DB::raw("DATE_FORMAT(created_at, '%Y-%m') as mes"), DB::raw('COUNT(*) as total'))
            ->where('status', 'finalizado')->where('created_at', '>=', $inicio)
            ->groupBy('id_usuarios', 'mes')->get()
            ->groupBy('id_usuarios');

        $usuarios = Usuario::query()->select('id_usuarios', 'nome_completo')->get();
        foreach ($usuarios as $usuario) {
            $usuario->comprasPorMes = $contagens->get($usuario->id_usuarios, collect())->keyBy('mes');
        }

        return view('admin.relatorios.usuarios', compact('usuarios'));
    }

    public function vendasPorFornecedor()
    {
        $inicio = now()->subMonths(5)->startOfMonth();
        $labels = [];
        for ($i = 0; $i < 6; $i++) $labels[] = now()->subMonths(5 - $i)->format('m/Y');

        // Agrega no banco para não hidratar produtos, itens e carrinhos de toda a loja.
        $totais = DB::table('produtos_fornecedores as p')
            ->join('carrinho_itens as i', 'i.produto_id', '=', 'p.id_produtos')
            ->join('carrinhos as c', 'c.id', '=', 'i.carrinho_id')
            ->where('c.status', 'finalizado')->where('c.created_at', '>=', $inicio)
            ->select('p.id_fornecedores', DB::raw("DATE_FORMAT(c.created_at, '%m/%Y') as mes"), DB::raw('SUM(i.quantidade) as total'))
            ->groupBy('p.id_fornecedores', 'mes')->get()->groupBy('id_fornecedores');

        $dadosFornecedores = DB::table('fornecedores')->select('id_fornecedores', 'nome_empresa')->get()->map(function ($fornecedor) use ($labels, $totais) {
            $porMes = $totais->get($fornecedor->id_fornecedores, collect())->keyBy('mes');
            return ['nome' => $fornecedor->nome_empresa, 'valores' => array_map(
                fn ($mes) => (int) ($porMes->get($mes)->total ?? 0), $labels
            )];
        });

        return view('admin.relatorios.fornecedores', compact('labels', 'dadosFornecedores'));
    }

    public function produtosMaisVendidos()
    {
        $inicio = now()->subDays(6)->startOfDay();
        $dias = [];
        $datas = [];
        for ($i = 6; $i >= 0; $i--) {
            $data = now()->subDays($i);
            $datas[] = $data->format('Y-m-d');
            $dias[] = $data->format('d/m');
        }

        $totais = DB::table('carrinho_itens as i')
            ->join('carrinhos as c', 'c.id', '=', 'i.carrinho_id')
            ->where('c.status', 'finalizado')->where('c.created_at', '>=', $inicio)
            ->select('i.produto_id', DB::raw('DATE(c.created_at) as dia'), DB::raw('SUM(i.quantidade) as total'))
            ->groupBy('i.produto_id', 'dia')->get()->groupBy('produto_id');

        // Preserva um card por produto, inclusive sem vendas, como fazia o relatório anterior.
        $produtosVendidos = ProdutoFornecedor::query()->select('id_produtos', 'nome')->get()->map(function ($produto) use ($totais, $datas, $dias) {
            $porDia = $totais->get($produto->id_produtos, collect())->keyBy('dia');
            $produto->dias = $dias;
            $produto->vendasPorDia = array_map(fn ($dia) => (int) ($porDia->get($dia)->total ?? 0), $datas);
            return $produto;
        });

        return view('admin.relatorios.produtos', compact('produtosVendidos'));
    }
}
