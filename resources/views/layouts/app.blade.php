<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <title>{{ $title ?? 'Laravel' }}</title>
    <script src="https://cdn.pluggy.ai/pluggy-connect/v2.7.0/pluggy-connect.js"></script>
</head>

<body class="bg-gray-100 dark:bg-neutral-900">
    {{ $slot }}
    {{-- Layout principal, lá no final do body --}}
    <script>
        console.log('Pluggy view carregada');

        document.addEventListener('DOMContentLoaded', () => {
            console.log('Tipo de PluggyConnect:', typeof PluggyConnect); // deve ser 'function'

            const btn = document.getElementById('connect-btn');

            btn.addEventListener('click', async () => {
                console.log('Botão clicado, buscando token...');

                try {
                    const response = await fetch("{{ url('/pluggy/token') }}");
                    if (!response.ok) {
                        throw new Error('Erro HTTP: ' + response.status);
                    }

                    const data = await response.json();
                    console.log('Token recebido:', data);

                    if (!data.token) {
                        throw new Error("Backend não retornou 'token'");
                    }

                    // VERSÃO NOVA DO SDK → PluggyConnect.init(...)
                    const pluggyConnect = new PluggyConnect({
                        connectToken: data.token,
                        language: 'pt',
                        onSuccess: (item) => {
                            console.log('Item conectado:', item);
                            alert('Banco conectado! ItemId: ' + item.id);
                        },
                        onError: (error) => {
                            console.error('Erro Pluggy:', error);
                            alert('Erro Pluggy: ' + (error?.message || 'desconhecido'));
                        },
                    });

                    pluggyConnect.init()
                } catch (e) {
                    console.error('Erro no fluxo Pluggy:', e);
                    alert('Erro: ' + e.message);
                }
            });
        });
    </script>
</body>

</html>