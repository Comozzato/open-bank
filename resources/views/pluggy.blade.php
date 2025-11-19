<script src="https://cdn.pluggy.ai/pluggy-connect/v2"></script>

<div id="pluggy-connect"></div>

<script>
    PluggyConnect.create({
        connectToken: "{{ $connectToken }}",
        products: ["transactions", "identity"],
        container: '#pluggy-connect',
        onSuccess: (result) => {
            console.log("Conectado!", result);
            // aqui vem o itemId
        }
    });
</script>