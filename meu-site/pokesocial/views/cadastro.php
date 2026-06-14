<form
method="POST"
action="controllers/CadastroController.php">

<input
name="nome"
placeholder="Nome">

<input
name="username"
placeholder="Username">

<input
name="email"
type="email"
placeholder="Email">

<input
name="senha"
type="password"
placeholder="Senha">

<input
name="confirmar"
type="password"
placeholder="Confirmar">

<input
type="date"
name="data_nascimento">

<select name="genero">

<option>
Feminino
</option>

<option>
Masculino
</option>

<option>
Outro
</option>

</select>

<button>

Cadastrar

</button>

</form>