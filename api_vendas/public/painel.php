<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Sistema de Vendas - Clientes</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 30px; background: #f5f5f5; }
    h1 { color: #333; }
    form { margin-bottom: 20px; }
    input { margin-right: 10px; padding: 5px; }
    button { padding: 5px 10px; margin-right: 5px; }
    ul { list-style: none; padding: 0; }
    li {
      background: #fff;
      margin-bottom: 10px;
      padding: 10px;
      border-radius: 6px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.1);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
  </style>
</head>
<body>
  <h1>Gerenciar Clientes</h1>

  <form id="formCliente">
    <input type="text" id="nome" placeholder="Nome" required>
    <input type="text" id="cpf" placeholder="CPF" required>
    <button type="submit">Adicionar</button>
  </form>

  <h2>Lista de Clientes</h2>
  <ul id="listaClientes"></ul>

  <script>
    const API_URL = 'http://localhost/api_vendas/public/clientes';
    const form = document.getElementById('formCliente');
    const lista = document.getElementById('listaClientes');

    //Carrega clientes do backend
    async function carregarClientes() {
      const res = await fetch(API_URL);
      const clientes = await res.json();
      lista.innerHTML = clientes.map(c => `
        <li>
          <span>${c.nome} - ${c.cpf}</span>
          <span>
            <button onclick="editarCliente('${c.cpf}', '${c.nome}')">Editar</button>
            <button onclick="deletarCliente('${c.cpf}')">Excluir</button>
          </span>
        </li>
      `).join('');
    }

    //Adicionar cliente (POST)
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const nome = document.getElementById('nome').value;
      const cpf = document.getElementById('cpf').value;

      const res = await fetch(API_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ nome, cpf })
      });

      if (res.ok) {
        form.reset();
        carregarClientes();
      } else {
        alert('Erro ao adicionar cliente!');
      }
    });

    //Editar cliente (PUT)
    async function editarCliente(cpfAntigo, nomeAntigo) {
      const novoNome = prompt("Novo nome para o cliente:", nomeAntigo);
      if (!novoNome) return;

      const res = await fetch(API_URL, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ cpf: cpfAntigo, nome: novoNome })
      });

      if (res.ok) {
        alert("Cliente atualizado!");
        carregarClientes();
      } else {
        alert("Erro ao atualizar cliente!");
      }
    }

    //Excluir cliente (DELETE)
    async function deletarCliente(cpf) {
      if (!confirm("Deseja realmente excluir este cliente?")) return;

      const res = await fetch(API_URL, {
        method: 'DELETE',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ cpf })
      });

      if (res.ok) {
        alert("Cliente removido!");
        carregarClientes();
      } else {
        alert("Erro ao excluir cliente!");
      }
    }

    carregarClientes();
  </script>
</body>
</html>
