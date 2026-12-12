@php
    $isDesejado = in_array($produto->id_produtos, $idsDesejados ?? []);
@endphp

<article class="group relative mx-auto w-full max-w-sm overflow-hidden rounded-2xl border border-white/10 bg-[#17191b] shadow-[0_16px_45px_rgba(0,0,0,.22)] transition duration-300 hover:-translate-y-1 hover:border-[#d5891b]/45 hover:shadow-[0_24px_55px_rgba(0,0,0,.34)]">

    {{-- Card clicável --}}
    <a href="{{ route('produtos.detalhes', $produto->id_produtos) }}" class="block h-full w-full focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#e0a443]">
        <div class="flex h-full flex-col">

            {{-- Imagem do produto --}}
            @php
                $fotos = is_array($produto->fotos) ? $produto->fotos : json_decode($produto->fotos, true);
                $foto = is_array($fotos) && count($fotos) > 0 ? $fotos[0] : null;
            @endphp
            <div class="aspect-[4/3] w-full overflow-hidden bg-[#202326]">
                <img src="{{ $foto ? asset('storage/' . $foto) : 'https://via.placeholder.com/400x400?text=Produto' }}" 
                     alt="Imagem do Produto" 
                     loading="lazy"
                     class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.04]" />
            </div>

            {{-- Conteúdo --}}
            <div class="flex flex-1 flex-col space-y-3 p-4 sm:p-5">
                <h3 class="truncate text-base font-semibold leading-snug text-white" title="{{ $produto->nome }}">
                    {{ $produto->nome }}
                </h3>

                <p class="text-[10px] font-semibold uppercase tracking-[.18em] text-[#d7a65d]">{{ $produto->categoria }}</p>

                <p class="mt-1 text-lg font-bold text-white">
                    R$ {{ number_format($produto->preco, 2, ',', '.') }}
                </p>

                {{-- Fornecedor --}}
                <div class="mt-2 flex items-center gap-2 border-t border-white/8 pt-3">
<img class="h-7 w-7 rounded-full border border-white/10 object-cover"
    src="{{ $produto->fornecedor?->foto 
            ? asset('storage/' . $produto->fornecedor->foto) 
            : 'https://via.placeholder.com/40x40?text=F' }}" 
    alt=""
    loading="lazy"
/>
                    <span class="truncate text-xs text-gray-400">
                        {{ $produto->fornecedor->nome_empresa ?? 'Fornecedor não informado' }}
                    </span>
                </div>



            </div>
        </div>
    </a>
</article>

{{-- Script AJAX para wishlist --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const forms = document.querySelectorAll('.wishlist-form');

        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const url = this.action;
                const button = this.querySelector('button svg');

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': this.querySelector('input[name="_token"]').value,
                        'Accept': 'application/json',
                    },
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        // alterna o fill do coração
                        if (data.action === 'adicionado') {
                            button.setAttribute('fill', '#d5891b');
                        } else {
                            button.setAttribute('fill', 'none');
                        }
                    }
                })
                .catch(err => console.error(err));
            });
        });
    });
</script>
