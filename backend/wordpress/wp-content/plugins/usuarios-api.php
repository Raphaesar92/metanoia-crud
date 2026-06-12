<?php

/**
 * Plugin Name: Usuarios API
 * Description: CRUD REST API para usuários customizados.
 * Version: 1.0
 */

if (!defined('ABSPATH')) exit;

register_activation_hook(__FILE__, function () {
    global $wpdb;

    $table = $wpdb->prefix . 'usuarios_crud';
    $charset = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS $table (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        nome VARCHAR(120) NOT NULL,
        email VARCHAR(160) NOT NULL,
        senha VARCHAR(255) NOT NULL,
        cpf VARCHAR(20) NOT NULL,
        data_nascimento DATE NOT NULL,
        imagem LONGTEXT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) $charset;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql);
});

add_action('rest_api_init', function () {
    register_rest_route('custom/v1', '/usuarios', [
        [
            'methods' => 'GET',
            'callback' => 'usuarios_listar',
            'permission_callback' => '__return_true',
        ],
        [
            'methods' => 'POST',
            'callback' => 'usuarios_criar',
            'permission_callback' => '__return_true',
        ],
    ]);

    register_rest_route('custom/v1', '/usuarios/(?P<id>\d+)', [
        [
            'methods' => 'GET',
            'callback' => 'usuarios_buscar',
            'permission_callback' => '__return_true',
        ],
        [
            'methods' => 'PUT',
            'callback' => 'usuarios_atualizar',
            'permission_callback' => '__return_true',
        ],
        [
            'methods' => 'DELETE',
            'callback' => 'usuarios_deletar',
            'permission_callback' => '__return_true',
        ],
    ]);
});

function usuarios_table()
{
    global $wpdb;
    return $wpdb->prefix . 'usuarios_crud';
}

function usuarios_listar()
{
    global $wpdb;

    $usuarios = $wpdb->get_results(
        "SELECT id, nome, email, cpf, data_nascimento, imagem, created_at 
         FROM " . usuarios_table() . " 
         ORDER BY id DESC",
        ARRAY_A
    );

    return rest_ensure_response($usuarios);
}

function usuarios_buscar($request)
{
    
    global $wpdb;

    $id = intval($request['id']);

    $usuario = $wpdb->get_row(
        $wpdb->prepare(
            "SELECT id, nome, email, cpf, data_nascimento, imagem, created_at 
             FROM " . usuarios_table() . " 
             WHERE id = %d",
            $id
        ),
        ARRAY_A
    );

    if (!$usuario) {
        return new WP_Error('not_found', 'Usuário não encontrado', ['status' => 404]);
    }

    return rest_ensure_response($usuario);
}

function usuarios_criar($request)
{
    global $wpdb;

    $data = $request->get_json_params();

    $wpdb->insert(usuarios_table(), [
        'nome' => sanitize_text_field($data['nome'] ?? ''),
        'email' => sanitize_email($data['email'] ?? ''),
        'senha' => password_hash($data['senha'] ?? '', PASSWORD_DEFAULT),
        'cpf' => sanitize_text_field($data['cpf'] ?? ''),
        'data_nascimento' => sanitize_text_field($data['data_nascimento'] ?? ''),
        'imagem' => isset($data['imagem']) ? $data['imagem'] : '',
    ]);

    return rest_ensure_response([
        'success' => true,
        'id' => $wpdb->insert_id,
    ]);
}

function usuarios_atualizar($request)
{
    global $wpdb;

    $id = intval($request['id']);
    $data = $request->get_json_params();

    $payload = [
        'nome' => sanitize_text_field($data['nome'] ?? ''),
        'email' => sanitize_email($data['email'] ?? ''),
        'cpf' => sanitize_text_field($data['cpf'] ?? ''),
        'data_nascimento' => sanitize_text_field($data['data_nascimento'] ?? ''),
    ];

    if (array_key_exists('imagem', $data)) {
        $payload['imagem'] = $data['imagem'];
    }

    if (!empty($data['senha'])) {
        $payload['senha'] = password_hash($data['senha'], PASSWORD_DEFAULT);
    }

    $wpdb->update(usuarios_table(), $payload, ['id' => $id]);

    return rest_ensure_response([
        'success' => true,
    ]);
}

function usuarios_deletar($request)
{
    global $wpdb;

    $id = intval($request['id']);
    $wpdb->delete(usuarios_table(), ['id' => $id]);

    return rest_ensure_response([
        'success' => true,
    ]);
}
