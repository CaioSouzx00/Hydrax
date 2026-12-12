<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="/imagens/hydrax/lch.png" type="image/png" />
    <title>Carrinho</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        #produtos-container .preco-promocional {
            @apply text-red-600 font-bold;
        }
        #produtos-container .preco-antigo {
            @apply line-through text-gray-500 text-sm;
        }
    </style>
</head>
<body class="min-h-screen bg-[#111315] bg-[radial-gradient(ellipse_at_50%_-20%,rgba(32,55,58,.38),transparent_55%),linear-gradient(180deg,#111315,#151719_52%,#101213)] text-[#f4f1eb] antialiased">

<div class="mx-auto mt-16 grid max-w-7xl grid-cols-1 gap-6 px-4 py-8 sm:px-6 lg:mt-20 lg:grid-cols-3 lg:gap-10 lg:px-8">

    <!-- COLUNA PRINCIPAL: CARRINHO -->
    <div class="lg:col-span-2">
        <!-- Voltar -->
        <div class="mb-6">
        <a href="{{ route('dashboard') }}"
   class="group fixed top-5 left-4 z-50 flex h-10 w-10 items-center rounded-full bg-[#14ba88] text-white overflow-hidden transition-all duration-300 ease-in-out hover:w-28 hover:bg-[#117c66]"
   title="Voltar" aria-label="Botão Voltar">
     <div class="flex items-center justify-center w-10 h-10 shrink-0">
         <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
             <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
         </svg>
     </div>
     <span class="ml-2 w-0 group-hover:w-auto opacity-0 group-hover:opacity-100 overflow-hidden whitespace-nowrap transition-all duration-300 ease-in-out">
         Voltar
     </span>
</a>
        </div>

        <h1 class="mb-6 text-2xl font-semibold tracking-wide text-white sm:text-3xl">SEU CARRINHO</h1>

        <!-- Mensagens -->
        @if(session('success'))
            <div role="status" class="mb-6 rounded-xl border border-emerald-400/20 bg-emerald-400/10 p-4 text-emerald-100">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div role="alert" class="mb-6 rounded-xl border border-red-400/20 bg-red-400/10 p-4 text-red-100">
                {{ session('error') }}
            </div>
        @endif

        @if($carrinho && $carrinho->itens->count() > 0)
            @php $total = 0; @endphp
            @foreach($carrinho->itens as $item)
                @php 
                    $subtotal = $item->quantidade * $item->produto->preco; 
                    $total += $subtotal; 
                    $fotos = $item->produto->fotos ?? [];
                    if (!is_array($fotos)) {
                        $fotos = json_decode((string) $fotos, true);
                        if (is_string($fotos)) {
                            $fotos = json_decode($fotos, true);
                        }
                    }
                    $foto = (is_array($fotos) && !empty($fotos)) ? $fotos[0] : null;
                @endphp

                <div class="flex flex-col items-start justify-between gap-4 rounded-2xl border border-white/8 bg-white/[.025] p-4 transition hover:border-white/15 hover:bg-white/[.04] sm:flex-row sm:items-center">

    <!-- Link para o detalhe do produto -->
        <a href="{{ route('produtos.detalhes', $item->produto->id_produtos) }}" class="flex min-w-0 flex-1 items-center gap-4">

        <!-- Imagem -->
        <img src="{{ $foto ? asset('storage/' . $foto) : 'https://via.placeholder.com/100' }}" 
             alt="{{ $item->produto->nome }}" 
             class="h-24 w-24 shrink-0 rounded-xl border border-white/8 object-cover sm:h-28 sm:w-28">

        <!-- Informações -->
        <div>
            <p class="font-semibold leading-snug text-white">{{ $item->produto->nome }}</p>
            <p class="text-gray-400">Tamanho: {{ $item->tamanho ?? 'Único' }}</p>
            <p class="text-gray-400">Quantidade: {{ $item->quantidade }}</p>
            @if($item->quantidade <= 2)
                <p class="mt-1 text-xs font-medium text-amber-300">Baixo estoque</p>
            @endif
            <p class="mt-1">Preço unitário: 
                <span class="font-semibold">R$ {{ number_format($item->produto->preco, 2, ',', '.') }}</span>
            </p>
            <p class="text-[#e0a443]">Subtotal:
                <span class="font-semibold">R$ {{ number_format($subtotal, 2, ',', '.') }}</span>
            </p>
        </div>
    </a>

    <!-- Botão remover -->
        <form action="{{ route('carrinho.remover', [$item->produto_id, $item->tamanho]) }}" method="POST" class="mt-1 sm:mt-0">
        @csrf
        @method('DELETE')
        <button type="submit" class="rounded-xl border border-red-400/20 bg-red-400/[.06] px-4 py-2.5 text-sm font-medium text-red-200 transition hover:border-red-400/40 hover:bg-red-400/15 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-300">
            Remover
        </button>
    </form>
</div>

            @endforeach
        @else
            <p class="rounded-2xl border border-white/8 bg-white/[.025] px-6 py-14 text-center text-gray-400">Seu carrinho está vazio.</p>
        @endif
    </div>

    <!-- COLUNA DIREITA: RESUMO DO PEDIDO -->
    <div class="h-fit rounded-2xl border border-white/10 bg-[#191c1e]/90 p-5 shadow-[0_18px_48px_rgba(0,0,0,.25)] lg:sticky lg:top-24 lg:mt-2 lg:p-6">
        <h2 class="mb-8 border-b border-white/8 pb-4 text-base font-semibold tracking-wide text-white">RESUMO DO PEDIDO</h2>

        <div class="flex justify-between text-gray-300 mb-2">
            <span>{{ $carrinho ? $carrinho->itens->sum('quantidade') : 0 }} item(s)</span>
            <span>R$ {{ number_format($total, 2, ',', '.') }}</span>
        </div>
        <div class="flex justify-between text-gray-300 mb-2">
            <span>Entrega</span>
            <span>R$ 15,00</span>
        </div>
        <div class="mb-6 flex justify-between border-t border-white/10 pt-4 text-lg font-semibold text-white">
            <span>Total</span>
            <span>R$ {{ number_format($total + 15, 2, ',', '.') }}</span>
        </div>

<a href="{{ route('carrinho.finalizar') }}" 
   class="inline-flex w-full items-center justify-center rounded-xl bg-[#d5891b] px-5 py-3.5 text-base font-semibold text-[#171412] shadow-lg transition hover:bg-[#e4a642] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#e0a443] focus-visible:ring-offset-2 focus-visible:ring-offset-[#191c1e] active:scale-[.99]">
    FINALIZAR COMPRA
</a>


        <div class="flex items-center space-x-4 mt-6">
            <img src="https://upload.wikimedia.org/wikipedia/commons/0/04/Visa.svg" class="h-6" alt="Visa">
            <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" class="h-6" alt="Mastercard">
            <img src="https://logospng.org/download/pix/logo-pix-icone-1024.png" class="h-6" alt="Pix">
        </div>
    </div>
</div>

<!-- RECOMENDAÇÕES -->
     <hr class="border-t ml-12 mr-12 border-[#d5891b]/20 my-12">
<div class="mx-auto mb-12 mt-14 max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="mb-7 border-b border-white/10 pb-4">
    <h2 class="w-fit text-xl font-semibold tracking-wide text-white sm:text-2xl">RECOMENDADOS PARA VOCÊ</h2>
    </div>
    <div id="produtos-container" 
         class="grid grid-cols-1 justify-center gap-4 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 lg:gap-5">
        @forelse($produtos ?? [] as $produto)
            @include('usuarios.partials.card-rec', ['produto' => $produto])
        @empty
            <p class="text-gray-400">Nenhum produto disponível no momento.</p>
        @endforelse
    </div>
</div>

@include('usuarios.partials.footer')
</body>
</html>
