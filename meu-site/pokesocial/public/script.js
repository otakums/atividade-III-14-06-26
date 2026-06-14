document.querySelectorAll(".curtir").forEach(btn=>{

    btn.addEventListener("click", async ()=>{

        try{

            const id = btn.dataset.id;

            const resposta = await fetch(
                "controllers/CurtidaController.php",
                {
                    method:"POST",
                    headers:{
                        "Content-Type":"application/x-www-form-urlencoded"
                    },
                    body:"post="+id
                }
            );

            const texto = await resposta.text();

            console.log(texto);

            const dados = JSON.parse(texto);

            btn.querySelector("span").innerText =
            dados.total;

        }catch(erro){

            alert("Erro na curtida");
            console.log(erro);

        }

    });

});

document.addEventListener("click", async (e) => {

    if(!e.target.classList.contains("btn-follow")){
        return;
    }

    const botao = e.target;

    const usuario = botao.dataset.usuario;

    try{

        const resposta = await fetch(
            "controllers/SeguirController.php",
            {
                method:"POST",
                headers:{
                    "Content-Type":"application/x-www-form-urlencoded"
                },
                body:"usuario="+usuario+"&ajax=1"
            }
        );

        const dados = await resposta.json();

        botao.innerText =
        dados.seguindo
        ? "Deixar de Seguir"
        : "Seguir";

    }catch(erro){

        console.log(erro);

    }

});