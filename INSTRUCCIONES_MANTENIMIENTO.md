# INSTRUCCIONES PARA MANTENER LA CALIDAD DEL CÓDIGO

## 📖 Introducción

Este documento describe cómo mantener la calidad y seguridad del código refactorizado del sistema de multas.

---

## 1. ANTES DE HACER CAMBIOS

### 1.1 Leer Documentación Requerida
- ✅ Leer `GUIA_MEJORES_PRACTICAS.md`
- ✅ Revisar `VULNERABILIDADES_CORREGIDAS.md`
- ✅ Entender patrones usados en el código actual

### 1.2 Crear Rama de Feature
```bash
git checkout -b feature/nombre-descriptivo
```

### 1.3 Asegurar Ambiente Local
```bash
# Verificar PHP version
php -v

# Verificar extensiones necesarias
php -m | grep -E 'mysql|pdo'

# Verificar permisos de carpetas
chmod 755 application/logs
chmod 755 application/cache
```

---

## 2. DURANTE EL DESARROLLO

### 2.1 Seguir Convenciones de Código

#### Nombres de Variables
```php
// ✅ CORRECTO
$user_id = 5;
$total_amount = 100.50;
$is_active = TRUE;

// ❌ INCORRECTO
$uid = 5;
$amt = 100.50;
$active = TRUE;  // ambiguo
```

#### Nombres de Métodos
```php
// ✅ CORRECTO
public function getUserById($id)
public function validateEmail($email)
public function saveData($data)

// ❌ INCORRECTO
public function get_user_by_id($id)    // Usar camelCase
public function validate_email($email)
public function save($data)             // muy genérico
```

### 2.2 Seguridad en Queries

```php
// ❌ NUNCA
$name = $_GET['name'];
$sql = "SELECT * FROM users WHERE name = '$name'";
$this->db->query($sql);

// ✅ SIEMPRE
$name = $this->input->get('name', TRUE);
$this->db->where('name', $name);
$this->db->get('users');
```

### 2.3 Validación de Inputs

```php
public function save()
{
    // 1. Obtener input
    $email = trim($this->input->post('email', TRUE));
    $age = (int)$this->input->post('age');

    // 2. Validar
    if (empty($email)) {
        return json_response(['error' => 'Email requerido']);
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return json_response(['error' => 'Email inválido']);
    }

    if ($age <= 0 || $age > 150) {
        return json_response(['error' => 'Edad inválida']);
    }

    // 3. Procesar
    // ...
}
```

### 2.4 Documentación Mientras Codificas

```php
/**
 * Calcula el total de multas pagadas por un usuario
 *
 * @param int $user_id - ID del usuario
 * @param string $start_date - Fecha de inicio (YYYY-MM-DD)
 * @param string $end_date - Fecha de fin (YYYY-MM-DD)
 * @return float - Total de multas pagadas
 * @throws Exception Si las fechas son inválidas
 */
public function calculateTotalPaidFines($user_id, $start_date, $end_date)
{
    // validar parámetros
    if ((int)$user_id <= 0) {
        throw new Exception('User ID debe ser positivo');
    }

    // proceso
    // ...
}
```

---

## 3. REVISIÓN ANTES DE COMMIT

### 3.1 Checklist de Código

- ✅ **Sintaxis**: `php -l archivo.php`
- ✅ **Sin var_dump/print_r**: Buscar en grep
- ✅ **Indentación**: 4 espacios consistentes
- ✅ **Nombres**: camelCase/PascalCase según corresponda
- ✅ **PHPDoc**: Presente en métodos públicos
- ✅ **Validación**: Inputs validados
- ✅ **SQL**: Query Builder usado (sin raw SQL)
- ✅ **Sesión**: has_userdata() verificado
- ✅ **Headers**: Content-Type especificado para JSON
- ✅ **Comentarios**: Comentario código muerto antes de eliminar

### 3.2 Buscar Patrones Inseguros

```bash
# Buscar SQL injection
grep -n "query\|sql" archivo.php | grep "\$"

# Buscar direct array access
grep -n "\['\|_\['" archivo.php

# Buscar var_dump
grep -n "var_dump\|print_r\|die\|exit" archivo.php
```

### 3.3 Verificar en Local

```php
// Crear archivo de test
$autoload = BASEPATH.'../application/models/Test_Model.php';

// Probar métodos principales
$model = new Test_Model();
$result = $model->get_data();
var_dump($result); // Solo en local

// Limpiar antes de commit
unset($autoload, $model, $result);
```

---

## 4. COMMIT Y PUSH

### 4.1 Mensajes de Commit

```bash
# ✅ CORRECTO
git commit -m "Fix: Corregida SQL Injection en get_multa()"
git commit -m "Feat: Agregada validación de email en usuario"
git commit -m "Refactor: Simplificada lógica en Areas controller"
git commit -m "Docs: Actualizada documentación de seguridad"

# ❌ INCORRECTO
git commit -m "arreglado"
git commit -m "cambios varios"
git commit -m "update"
```

### 4.2 Antes de Push

```bash
# Verificar cambios
git diff HEAD

# Verificar que commits sean solo de este archivo
git log -1 --stat

# Ejecutar tests locales (si existen)
# php tests/run.php

# Push
git push origin feature/nombre-descriptivo
```

### 4.3 Pull Request

1. Describir el cambio en detalle
2. Referenciar issue (si existe): `Fixes #123`
3. Listar cambios principales
4. Incluir instrucciones de testing

---

## 5. CODE REVIEW CHECKLIST

### 5.1 Puntos a Revisar

**Seguridad:**
- ✅ ¿Se usa Query Builder para BD?
- ✅ ¿Se valida el tipo de datos?
- ✅ ¿Se verifica la sesión?
- ✅ ¿Se especifica Content-Type?

**Calidad:**
- ✅ ¿Sigue estándares PSR-2?
- ✅ ¿Tiene PHPDoc?
- ✅ ¿Nombres son claros?
- ✅ ¿Hay comentarios innecesarios?

**Mantenibilidad:**
- ✅ ¿Es fácil de entender?
- ✅ ¿Hay responsabilidad única?
- ✅ ¿Se pueden reutilizar métodos?

---

## 6. TESTING

### 6.1 Crear Función de Prueba

```php
// En controller o helper
public function test_seguridad()
{
    // Test 1: Validar SQL Injection prevention
    $malicious = "' OR '1'='1";
    $this->db->where('nombre', $malicious);
    $result = $this->db->get('tabla')->result();
    // Verificar que solo retorna datos coincidentes

    // Test 2: Validar sesión
    $this->session->sess_destroy();
    $this->index();  // Debe redirigir a login

    // Test 3: Validar JSON responses
    $response = json_encode(['estado' => 'success']);
    $decoded = json_decode($response, TRUE);
    assert($decoded['estado'] === 'success');
}
```

### 6.2 Testing Manual

```
1. Funcionalidad básica
   - Crear nuevo registro
   - Leer datos
   - Actualizar
   - Eliminar

2. Seguridad
   - Intentar SQL Injection
   - Intentar bypass de sesión
   - Intentar XSS

3. Edge cases
   - Campos vacíos
   - Datos muy largos
   - Caracteres especiales
```

---

## 7. RESOLUCIÓN DE PROBLEMAS

### 7.1 Si encuentra Vulnerable

1. **Documentar**: Crear issue en GitHub
2. **Revertir**: Si afecta producción
   ```bash
   git revert <commit-hash>
   ```
3. **Corregir**: En rama feature
4. **Testar**: Localmente
5. **Resubmit**: Pull request con fix

### 7.2 Si el Test Falla

```bash
# Ver logs
tail -f application/logs/log-*.php

# Ver último query
echo $this->db->last_query();

# Debuggear paso a paso
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

---

## 8. MANTENER LA CALIDAD A LARGO PLAZO

### 8.1 Revisiones Periódicas

**Cada semana:**
- Revisar nuevos commits
- Verificar que se siguen estándares
- Buscar deuda técnica

**Cada mes:**
- Auditoría de seguridad
- Análisis de performance
- Actualizar documentación

**Cada trimestre:**
- Refactorización de código viejo
- Actualizar dependencias
- Tests de carga

### 8.2 Métricas a Monitorear

```
- Número de errores en logs
- Tiempo de respuesta promedio
- Número de queries lentas
- Tasa de error en JSON responses
- Acceso no autorizado (403/401)
```

### 8.3 Continuous Improvement

```
1. Recolectar feedback
2. Identificar mejoras
3. Priorizar cambios
4. Implementar iterativamente
5. Volver a 1
```

---

## 9. ESTRUCTURA DE NUEVOS ARCHIVOS

### 9.1 Nuevo Controller

```php
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Descripción del controlador
 */
class New_Controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Cargar modelos
        $this->load->model('Model_Name');
    }

    /**
     * Descripción del método
     */
    public function index()
    {
        // Verificar sesión
        if (!$this->_check_auth()) {
            redirect(base_url());
            return;
        }

        // Lógica
        // ...
    }

    /**
     * Método privado para verificar autenticación
     */
    private function _check_auth()
    {
        return $this->session->has_userdata('usuario');
    }
}
```

### 9.2 Nuevo Model

```php
<?php

/**
 * Descripción del modelo
 */
class New_Model extends CI_Model
{
    private $table = 'tabla_name';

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
}
```

---

## 10. RECURSOS Y REFERENCIAS

- [CodeIgniter User Guide](https://codeigniter.com/user_guide/index.html)
- [PSR-2 Standard](https://www.php-fig.org/psr/psr-2/)
- [OWASP Security Guidelines](https://owasp.org/)
- Documentos en este proyecto: `/GUIA_MEJORES_PRACTICAS.md`

---

## ⚠️ IMPORTANTE

**NUNCA:**
- ❌ Pushear código sin testar
- ❌ Ignorar warnings de PHP
- ❌ Usar raw SQL queries
- ❌ Acceder a `$_GET/$_POST` directamente
- ❌ Confiar en input del usuario
- ❌ Pushear sin documentar
- ❌ Revertir cambios sin avisar

**SIEMPRE:**
- ✅ Testar localmente primero
- ✅ Seguir estándares de código
- ✅ Usar Query Builder
- ✅ Usar `$this->input`
- ✅ Validar y sanitizar
- ✅ Documentar cambios
- ✅ Comunicar reverting

---

**Última actualización**: 3 de Febrero de 2026  
**Versión**: 1.0

