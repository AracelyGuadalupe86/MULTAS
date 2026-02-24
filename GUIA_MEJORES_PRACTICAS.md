# Guía de Mejores Prácticas - Sistema de Multas

## Introducción

Este documento proporciona directrices para mantener la calidad y seguridad del código del sistema de multas.

---

## 1. Estándares de Codificación PHP

### 1.1 Formato General

```php
<?php
// Use namespace (futuro)
namespace App;

// Imports
use CI_Model;
use CI_Controller;

/**
 * Description of class
 */
class ExampleClass extends CI_Model
{
    /**
     * Property description
     * @var type
     */
    private $property;

    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Method description
     *
     * @param type $param Description
     * @return type Description
     */
    public function exampleMethod($param)
    {
        if ($param === NULL) {
            return FALSE;
        }

        return TRUE;
    }
}
```

### 1.2 Convenciones de Nombres

| Elemento | Convención | Ejemplo |
|----------|-----------|---------|
| Classes | PascalCase | `UserModel`, `LoginController` |
| Methods | camelCase | `getUserData()`, `validateInput()` |
| Variables | snake_case | `$user_data`, `$is_active` |
| Constants | UPPER_SNAKE_CASE | `DB_HOST`, `MAX_RETRIES` |
| Functions | snake_case | `get_user_by_id()` |
| Properties | camelCase | `$userData`, `$isActive` |

### 1.3 Indentación

- Use **4 espacios** por nivel
- NUNCA mezcle tabs y espacios
- Máximo 120 caracteres por línea

```php
// ✅ Correcto
if ($condition) {
    $value = calculate();
    if ($value > 10) {
        doSomething();
    }
}

// ❌ Incorrecto
if ($condition)
    {
        $value = calculate();
            if ($value > 10)
                {
                    doSomething();
                }
    }
```

---

## 2. Seguridad de Base de Datos

### 2.1 Query Builder vs Raw SQL

**❌ NUNCA hacer esto**:
```php
$user_id = $_GET['id'];
$sql = "SELECT * FROM users WHERE id = $user_id";
$result = $this->db->query($sql);
```

**✅ SIEMPRE hacer esto**:
```php
$user_id = (int)$this->input->get('id');
$this->db->select('*');
$this->db->where('id', $user_id);
$result = $this->db->get('users');
```

### 2.2 Prepared Statements Pattern

```php
// Query Builder de CodeIgniter automáticamente prepara statements
$this->db->where('username', $username);  // Escapado automáticamente
$this->db->where('active', TRUE);
$result = $this->db->get('usuarios');
```

### 2.3 Validación de Entrada

```php
// 1. Obtener input de forma segura
$email = $this->input->post('email', TRUE);  // TRUE = XSS filtering

// 2. Validar
if (!valid_email($email)) {
    show_error('Email inválido');
    return;
}

// 3. Sanitizar
$email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');

// 4. Usar en query
$this->db->where('email', $email);
```

---

## 3. Validación y Seguridad de Inputs

### 3.1 Tipo Casting

```php
// De POST
$id = (int)$this->input->post('id');           // Integer
$name = trim($this->input->post('name', TRUE)); // String
$active = (bool)$this->input->post('active');   // Boolean
$price = (float)$this->input->post('price');    // Float

// Validación inmediata
if ($id <= 0) {
    return show_error('ID debe ser positivo');
}
```

### 3.2 Métodos Seguros de Input

```php
// ✅ CORRECTO - Con XSS filtering
$input = $this->input->post('field', TRUE);

// ✅ CORRECTO - Sin filtering (si lo necesita)
$input = trim($this->input->post('field'));

// ❌ INCORRECTO
$input = $_POST['field'];  // Sin validación
```

### 3.3 Validación de Arrays

```php
$required_fields = ['nombre', 'email', 'telefono'];

foreach ($required_fields as $field) {
    if (empty($this->input->post($field))) {
        return json_response([
            'estado' => 'error',
            'mensaje' => "Campo requerido: $field"
        ]);
    }
}
```

---

## 4. Sesiones y Autenticación

### 4.1 Verificación de Sesión

```php
// ✅ CORRECTO
if (!$this->session->has_userdata('usuario') || 
    !$this->session->userdata('usuario')['activo']) {
    redirect(base_url());
    return;
}

// ❌ INCORRECTO
if ($this->session->userdata('usuario')['activo']) {
    // Causa notice si 'usuario' no existe
}
```

### 4.2 Establecer Sesión

```php
// ✅ CORRECTO
$user_data = [
    'usuario' => [
        'id' => $user->id,
        'nombre' => $user->nombre,
        'activo' => TRUE
    ]
];
$this->session->set_userdata($user_data);
```

### 4.3 Cerrar Sesión

```php
// ✅ Correcto
$this->session->sess_destroy();
redirect(base_url());
```

---

## 5. Respuestas JSON

### 5.1 Formato Estándar

```php
// Response exitosa
$response = [
    'estado' => 'success',
    'datos' => $data,
    'mensaje' => 'Operación completada'
];

// Response de error
$response = [
    'estado' => 'error',
    'mensaje' => 'Descripción del error',
    'codigo' => 400
];

header('Content-Type: application/json');
echo json_encode($response);
```

### 5.2 Con HTTP Status Codes

```php
public function save_data()
{
    if (!$this->_validate_input()) {
        http_response_code(400);
        echo json_encode(['estado' => 'error', 'msg' => 'Validación falló']);
        return;
    }

    if ($this->Model->save($data)) {
        http_response_code(201);  // Created
        echo json_encode(['estado' => 'success']);
    } else {
        http_response_code(500);  // Server Error
        echo json_encode(['estado' => 'error', 'msg' => 'Error al guardar']);
    }
}
```

---

## 6. Manejo de Errores

### 6.1 Try-Catch

```php
try {
    $result = $this->Model->save($data);
    if (!$result) {
        throw new Exception('No se pudo guardar');
    }
    return TRUE;
} catch (Exception $e) {
    log_message('error', $e->getMessage());
    show_error('Error al procesar solicitud');
    return FALSE;
}
```

### 6.2 Validación con Guard Clauses

```php
// ✅ CORRECTO - Guard clauses (early returns)
public function process($data)
{
    if (empty($data['nombre'])) {
        return FALSE;
    }

    if (empty($data['email'])) {
        return FALSE;
    }

    if (!valid_email($data['email'])) {
        return FALSE;
    }

    // Lógica principal aquí
    return $this->save($data);
}

// ❌ INCORRECTO - Anidación profunda
public function process($data)
{
    if (!empty($data['nombre'])) {
        if (!empty($data['email'])) {
            if (valid_email($data['email'])) {
                return $this->save($data);
            }
        }
    }
    return FALSE;
}
```

---

## 7. PHPDoc y Comentarios

### 7.1 Estructura de PHPDoc

```php
/**
 * Descripción corta de la función
 *
 * Descripción larga si es necesario, puede
 * ocupar múltiples líneas
 *
 * @param int $user_id ID del usuario
 * @param string $status Nuevo estado (active/inactive)
 * @return boolean TRUE si fue exitoso, FALSE en caso contrario
 * @throws Exception Si el usuario no existe
 *
 * @example
 * $result = update_user_status(5, 'active');
 */
public function update_user_status($user_id, $status)
{
    // implementación
}
```

### 7.2 Comentarios en Código

```php
// ✅ Comentarios útiles
// Validar que el usuario no sea administrador
if ($user->role !== 'admin') {
    // ...
}

// ❌ Comentarios inútiles
// Incrementar contador
$count++;

// ❌ Comentarios obvioss
// Asignar valor a variable
$name = 'John';
```

---

## 8. Estructura de Controladores

### 8.1 Patrón Básico

```php
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ExampleController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Example_Model');
    }

    /**
     * Acción principal (index)
     */
    public function index()
    {
        // Verificar sesión
        if (!$this->_check_session()) {
            redirect(base_url());
            return;
        }

        // Cargar datos
        $data = $this->Example_Model->get_all();

        // Preparar vista
        $this->load->view('header', ['title' => 'Example']);
        $this->load->view('example', ['data' => $data]);
        $this->load->view('footer');
    }

    /**
     * Acción AJAX para obtener datos
     */
    public function get_data()
    {
        $id = (int)$this->input->post('id');

        if ($id <= 0) {
            echo json_encode(['estado' => 'error']);
            return;
        }

        $data = $this->Example_Model->get_by_id($id);

        header('Content-Type: application/json');
        echo json_encode(['estado' => 'success', 'data' => $data]);
    }

    /**
     * Método privado de verificación
     */
    private function _check_session()
    {
        return $this->session->has_userdata('usuario') &&
               $this->session->userdata('usuario')['activo'];
    }
}
```

---

## 9. Estructura de Modelos

### 9.1 Patrón Básico

```php
<?php

class Example_Model extends CI_Model
{
    private $table = 'examples';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Obtiene todos los registros
     */
    public function get_all()
    {
        return $this->db->get($this->table)->result();
    }

    /**
     * Obtiene un registro por ID
     */
    public function get_by_id($id)
    {
        return $this->db->where('id', (int)$id)
                       ->get($this->table)
                       ->row();
    }

    /**
     * Crea nuevo registro
     */
    public function create($data)
    {
        if ($this->db->insert($this->table, $data)) {
            return $this->db->insert_id();
        }
        return FALSE;
    }

    /**
     * Actualiza un registro
     */
    public function update($id, $data)
    {
        $this->db->where('id', (int)$id);
        return $this->db->update($this->table, $data);
    }

    /**
     * Elimina un registro
     */
    public function delete($id)
    {
        $this->db->where('id', (int)$id);
        return $this->db->delete($this->table);
    }
}
```

---

## 10. Checklist de Pre-Commit

Antes de hacer commit, verificar:

- ✅ Código no tiene syntax errors
- ✅ No hay variables no definidas
- ✅ Indentación es consistente
- ✅ PHPDoc está presente
- ✅ Sin SQL Injection vulnerabilities
- ✅ Inputs están validados
- ✅ Headers HTTP son correctos
- ✅ Sesión se verifica correctamente
- ✅ Nombres de variables/métodos son claros
- ✅ No hay commented code
- ✅ No hay var_dump() o print_r()
- ✅ Máximo 120 caracteres por línea

---

## 11. Debugging Tips

### 11.1 Logging

```php
// Log de información
log_message('info', 'Usuario ' . $user_id . ' inició sesión');

// Log de error
log_message('error', 'Fallo al guardar datos: ' . $db->last_query());

// Log de debug
if (ENVIRONMENT === 'development') {
    log_message('debug', 'Variables: ' . json_encode($data));
}
```

### 11.2 Ver Query Actual

```php
$this->db->select('*');
$this->db->where('id', 5);
echo $this->db->get_compiled_select('users');  // Ver SQL antes de ejecutar
```

---

## 12. Performance Best Practices

### 12.1 Queries Optimizadas

```php
// ❌ N+1 Problem
$users = $this->db->get('users')->result();
foreach ($users as $user) {
    $profile = $this->db->where('user_id', $user->id)->get('profiles')->row();
    // Una query por usuario
}

// ✅ Join
$this->db->select('users.*, profiles.*');
$this->db->from('users');
$this->db->join('profiles', 'users.id = profiles.user_id');
$data = $this->db->get()->result();  // Una sola query
```

### 12.2 Caché

```php
// Guardar en caché
$this->cache->save('user_list', $users, 3600);  // 1 hora

// Obtener del caché
if (!$users = $this->cache->get('user_list')) {
    $users = $this->User_Model->get_all();
    $this->cache->save('user_list', $users, 3600);
}
```

---

## Referencias

- [CodeIgniter User Guide](https://codeigniter.com/user_guide/index.html)
- [PHP PSR Standards](https://www.php-fig.org/psr/)
- [OWASP Top 10](https://owasp.org/www-project-top-ten/)

---

**Última actualización**: Febrero 2026
**Versión**: 1.0

