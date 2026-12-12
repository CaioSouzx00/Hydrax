<article class="group relative mx-auto w-full max-w-sm overflow-hidden rounded-2xl border border-white/10 bg-[#17191b] shadow-[0_16px_45px_rgba(0,0,0,.22)] transition duration-300 hover:-translate-y-1 hover:border-[#d5891b]/45 hover:shadow-[0_24px_55px_rgba(0,0,0,.34)]">
    <a href="{{ route('produtos.detalhes', $produto->id_produtos) }}" class="block focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#e0a443]">
        @php
            $fotos = is_array($produto->fotos) ? $produto->fotos : json_decode($produto->fotos, true);
            $foto = is_array($fotos) && count($fotos) > 0 ? $fotos[0] : null;
        @endphp

        <div class="relative aspect-[4/3] overflow-hidden bg-[#202326]">
            <img
                id="main-image-{{ $produto->id_produtos }}"
                src="{{ $foto ? asset('storage/' . $foto) : 'https://via.placeholder.com/400x400?text=Produto' }}"
                alt="{{ $produto->nome }}"
                loading="lazy"
                class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.04]"
            />

            @if($fotos && count($fotos) > 1)
                <div class="absolute inset-x-3 bottom-3 flex justify-center gap-2 opacity-0 transition duration-300 group-hover:opacity-100 group-focus-within:opacity-100">
                    @foreach($fotos as $miniatura)
                        <img
                            src="{{ asset('storage/' . $miniatura) }}"
                            alt=""
                            loading="lazy"
                            class="h-10 w-10 cursor-pointer rounded-lg border border-white/30 object-cover shadow-lg transition hover:scale-105 hover:border-[#e0a443]"
                            onclick="event.preventDefault(); document.getElementById('main-image-{{ $produto->id_produtos }}').src=this.src"
                        >
                    @endforeach
                </div>
            @endif
        </div>

        <div class="space-y-3 p-4 sm:p-5">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="mb-1 text-[10px] font-semibold uppercase tracking-[.18em] text-[#d7a65d]">
                        {{ $produto->marca->nome ?? $produto->categoria }}
                    </p>
                    <h3 class="truncate text-base font-semibold leading-snug text-white" title="{{ $produto->nome }}">
                        {{ $produto->nome }}
                    </h3>
                </div>
                <p class="shrink-0 text-base font-bold text-white">
                    R$ {{ number_format($produto->preco, 2, ',', '.') }}
                </p>
            </div>

            <div class="flex items-center justify-between gap-3 border-t border-white/8 pt-3">
                <div class="flex min-w-0 items-center gap-2">
                    <img
                        src="{{ $produto->fornecedor->foto ? asset('storage/' . $produto->fornecedor->foto) : 'https://via.placeholder.com/40x40?text=F' }}"
                        alt=""
                        loading="lazy"
                        class="h-7 w-7 shrink-0 rounded-full border border-white/10 object-cover"
                    >
                    <span class="truncate text-xs text-gray-400">
                        {{ $produto->fornecedor->nome_empresa ?? 'Fornecedor não informado' }}
                    </span>
                </div>

                <div class="flex shrink-0 items-center gap-1" aria-label="Avaliação média {{ number_format($produto->avaliacoes_avg_nota ?? 0, 1, ',', '.') }} de 5">
                    @php
                        $notaMediaCard = $produto->avaliacoes_avg_nota ?? 0;
                        $avaliacoesContador = $produto->avaliacoes_count ?? 0;
                    @endphp
                    <span class="text-sm text-[#e0a443]" aria-hidden="true">★</span>
                    <span class="text-xs font-medium text-gray-300">{{ number_format($notaMediaCard, 1, ',', '.') }}</span>
                    @if($avaliacoesContador > 0)
                        <span class="text-xs text-gray-500">({{ $avaliacoesContador }})</span>
                    @endif
                </div>
            </div>
        </div>
    </a>

    <form action="{{ route('lista-desejos.store', $produto->id_produtos) }}" method="POST" class="wishlist-form absolute right-3 top-3 z-20">
        @csrf
        @php $isDesejado = in_array($produto->id_produtos, $idsDesejados); @endphp
        <button
            type="submit"
            aria-label="{{ $isDesejado ? 'Remover dos favoritos' : 'Adicionar aos favoritos' }}"
            class="flex h-10 w-10 items-center justify-center rounded-full border border-white/20 bg-[#111318]/85 text-[#e0a443] shadow-lg backdrop-blur transition hover:scale-105 hover:border-[#e0a443]/70 hover:bg-[#111318] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#e0a443] active:scale-95"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="{{ $isDesejado ? '#d5891b' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg>
        </button>
    </form>
</article>
