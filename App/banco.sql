
create database db_pedidos;
	use db_pedidos;

	create table tb_usuarios(
		id_usuario serial primary key,
		nome_usuario varchar(100),
		cpf_usuario varchar(20),
		email_usuario varchar(100),
		nivel_usuario varchar(20),
		endereco_usuario varchar(500),
		senha_usuario varchar(255),
		data_usuario varchar(255)
		)

		create table tb_produtos(
		id_produto serial primary key,
		nome_produto varchar(50),
		preco_custo varchar(20),
		preco_venda varchar(20),
		quantidade varchar(20),
		descricao varchar(500),
		data_produto varchar(100)
		)
		
		create table tb_clientes(
		id_cliente serial primary key,
		nome_cliente varchar(100),
		cpf_cliente varchar(50),
		endereco_cliente varchar(500),
		cidade_cliente varchar(100),
		fone_cliente varchar(20),
		data_cliente varchar(50)
		)

		create table tb_vendas(
		id_venda serial primary key,
		valor varchar(100),
		pagamento varchar(50),
		cliente int,
		usuario varchar(255),
		data_venda varchar(50),
		foreign key(cliente) references tb_clientes (id_cliente)
		)
		
		create table tb_pedidos_venda(
		id_pedido_venda serial primary key,
		produto int,
		quantia varchar(50),
		sub_total varchar(20),
		venda int,
		foreign key (produto) references tb_produtos (id_produto),
		foreign key (venda) references tb_vendas (id_venda)
		)