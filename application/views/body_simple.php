<!-- Begin Page Content -->
<div class="container-fluid">

  <!-- Hero Section -->
  <div class="row mb-4">
    <div class="col-lg-12">
      <div class="card shadow-xl border-0 overflow-hidden" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 20px;">
        <div class="card-body p-5 position-relative">
          <div class="row align-items-center">
            <div class="col-auto">
              <div class="hero-icon-wrapper">
                <i class="fas fa-book-open hero-icon"></i>
              </div>
            </div>
            <div class="col">
              <h1 class="hero-title mb-2">Sistema de Gestión de Multas</h1>
              <p class="hero-subtitle mb-0">Universidad Tecnológica de Puebla</p>
              <div class="hero-decoration"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Quick Stats Row -->
  <div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="stat-card stat-card-primary">
        <div class="stat-card-body">
          <div class="stat-icon-wrapper">
            <i class="fas fa-file-alt"></i>
          </div>
          <div class="stat-content">
            <div class="stat-title">Multas</div>
            <div class="stat-value">Registrar & Gestionar</div>
            <div class="stat-subtitle">Control de sanciones</div>
          </div>
        </div>
        <div class="stat-decoration"></div>
      </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
      <div class="stat-card stat-card-success">
        <div class="stat-card-body">
          <div class="stat-icon-wrapper">
            <i class="fas fa-book"></i>
          </div>
          <div class="stat-content">
            <div class="stat-title">Inventario</div>
            <div class="stat-value">Biblioteca</div>
            <div class="stat-subtitle">Control de materiales</div>
          </div>
        </div>
        <div class="stat-decoration"></div>
      </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
      <div class="stat-card stat-card-warning">
        <div class="stat-card-body">
          <div class="stat-icon-wrapper">
            <i class="fas fa-chart-line"></i>
          </div>
          <div class="stat-content">
            <div class="stat-title">Reportes</div>
            <div class="stat-value">Análisis</div>
            <div class="stat-subtitle">Estadísticas e informes</div>
          </div>
        </div>
        <div class="stat-decoration"></div>
      </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
      <div class="stat-card stat-card-info">
        <div class="stat-card-body">
          <div class="stat-icon-wrapper">
            <i class="fas fa-users"></i>
          </div>
          <div class="stat-content">
            <div class="stat-title">Usuarios</div>
            <div class="stat-value">Administración</div>
            <div class="stat-subtitle">Gestión de cuentas</div>
          </div>
        </div>
        <div class="stat-decoration"></div>
      </div>
    </div>
  </div>

  <!-- Main Features Row -->
  <div class="row mb-4">
    <div class="col-lg-12">
      <div class="action-card shadow-lg border-0">
        <div class="action-card-header">
          <h6 class="action-card-title">
            <i class="fas fa-rocket"></i> Acciones Rápidas
          </h6>
        </div>
        <div class="action-card-body">
          <div class="row">
            <div class="col-md-6 mb-3">
              <a href="<?= base_url('nueva') ?>" class="action-btn action-btn-primary">
                <div class="action-btn-icon">
                  <i class="fas fa-plus-circle"></i>
                </div>
                <div class="action-btn-content">
                  <span class="action-btn-title">Nueva Multa</span>
                  <span class="action-btn-subtitle">Crear nueva sanción</span>
                </div>
              </a>
            </div>
            <div class="col-md-6 mb-3">
              <a href="<?= base_url('existente') ?>" class="action-btn action-btn-info">
                <div class="action-btn-icon">
                  <i class="fas fa-search"></i>
                </div>
                <div class="action-btn-content">
                  <span class="action-btn-title">Buscar Multa</span>
                  <span class="action-btn-subtitle">Consultar existentes</span>
                </div>
              </a>
            </div>
            <div class="col-md-6 mb-3">
              <a href="<?= base_url('inventario') ?>" class="action-btn action-btn-success">
                <div class="action-btn-icon">
                  <i class="fas fa-book"></i>
                </div>
                <div class="action-btn-content">
                  <span class="action-btn-title">Inventario</span>
                  <span class="action-btn-subtitle">Gestionar materiales</span>
                </div>
              </a>
            </div>
            <div class="col-md-6 mb-3">
              <a href="<?= base_url('reportes') ?>" class="action-btn action-btn-warning">
                <div class="action-btn-icon">
                  <i class="fas fa-chart-bar"></i>
                </div>
                <div class="action-btn-content">
                  <span class="action-btn-title">Reportes</span>
                  <span class="action-btn-subtitle">Ver estadísticas</span>
                </div>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>


</div>
<!-- /.container-fluid -->

<!-- Estilos adicionales para diseño moderno -->
<style>
/* Hero Section Styles */
.hero-icon-wrapper {
  width: 80px;
  height: 80px;
  background: rgba(255, 255, 255, 0.2);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  backdrop-filter: blur(10px);
  border: 2px solid rgba(255, 255, 255, 0.3);
  animation: float 3s ease-in-out infinite;
}

.hero-icon {
  font-size: 2.5rem;
  color: white;
}

.hero-title {
  font-size: 2.5rem;
  font-weight: 700;
  color: white;
  text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
  animation: slideInLeft 0.8s ease-out;
}

.hero-subtitle {
  font-size: 1.2rem;
  color: rgba(255, 255, 255, 0.9);
  font-weight: 300;
  animation: slideInLeft 1s ease-out;
}

.hero-decoration {
  position: absolute;
  bottom: -20px;
  left: 0;
  right: 0;
  height: 4px;
  background: linear-gradient(90deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4);
  border-radius: 2px;
  animation: shimmer 2s linear infinite;
}

/* Stat Cards */
.stat-card {
  border-radius: 16px;
  overflow: hidden;
  position: relative;
  background: white;
  box-shadow: 0 4px 20px rgba(0,0,0,0.08);
  transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  cursor: pointer;
  height: 140px;
}

.stat-card:hover {
  transform: translateY(-8px) scale(1.02);
  box-shadow: 0 12px 40px rgba(0,0,0,0.15);
}

.stat-card-body {
  padding: 1.5rem;
  display: flex;
  align-items: center;
  height: 100%;
  position: relative;
  z-index: 2;
}

.stat-icon-wrapper {
  width: 60px;
  height: 60px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-right: 1rem;
  font-size: 1.5rem;
  color: white;
  transition: all 0.3s ease;
}

.stat-card-primary .stat-icon-wrapper {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.stat-card-success .stat-icon-wrapper {
  background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
}

.stat-card-warning .stat-icon-wrapper {
  background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.stat-card-info .stat-icon-wrapper {
  background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}

.stat-content {
  flex: 1;
}

.stat-title {
  font-size: 0.875rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  margin-bottom: 0.25rem;
}

.stat-card-primary .stat-title { color: #667eea; }
.stat-card-success .stat-title { color: #11998e; }
.stat-card-warning .stat-title { color: #f093fb; }
.stat-card-info .stat-title { color: #4facfe; }

.stat-value {
  font-size: 1.25rem;
  font-weight: 700;
  color: #2d3748;
  margin-bottom: 0.25rem;
}

.stat-subtitle {
  font-size: 0.75rem;
  color: #718096;
}

.stat-decoration {
  position: absolute;
  top: -50%;
  right: -50%;
  width: 200%;
  height: 200%;
  background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
  border-radius: 50%;
  transition: all 0.3s ease;
}

.stat-card:hover .stat-decoration {
  top: -30%;
  right: -30%;
}

/* Action Cards */
.action-card {
  border-radius: 20px;
  overflow: hidden;
  background: white;
  border: 1px solid rgba(0,0,0,0.05);
}

.action-card-header {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 1.5rem;
  color: white;
}

.action-card-title {
  font-size: 1.25rem;
  font-weight: 600;
  margin: 0;
  display: flex;
  align-items: center;
}

.action-card-title i {
  margin-right: 0.5rem;
}

.action-card-body {
  padding: 2rem;
  background: linear-gradient(135deg, #f8f9ff 0%, #ffffff 100%);
}

.action-btn {
  display: flex;
  align-items: center;
  padding: 1.25rem 1.5rem;
  border-radius: 16px;
  text-decoration: none;
  color: white;
  transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  position: relative;
  overflow: hidden;
  border: none;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.action-btn:hover {
  transform: translateY(-4px) scale(1.02);
  box-shadow: 0 8px 25px rgba(0,0,0,0.2);
  text-decoration: none;
  color: white;
}

.action-btn-primary {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.action-btn-info {
  background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}

.action-btn-success {
  background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
}

.action-btn-warning {
  background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.action-btn-icon {
  width: 50px;
  height: 50px;
  background: rgba(255, 255, 255, 0.2);
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-right: 1rem;
  font-size: 1.25rem;
  backdrop-filter: blur(10px);
}

.action-btn-content {
  flex: 1;
}

.action-btn-title {
  display: block;
  font-size: 1.125rem;
  font-weight: 600;
  margin-bottom: 0.25rem;
}

.action-btn-subtitle {
  display: block;
  font-size: 0.875rem;
  opacity: 0.9;
}

/* Animations */
@keyframes float {
  0%, 100% { transform: translateY(0px); }
  50% { transform: translateY(-10px); }
}

@keyframes slideInLeft {
  0% { opacity: 0; transform: translateX(-30px); }
  100% { opacity: 1; transform: translateX(0); }
}

@keyframes shimmer {
  0% { background-position: -200% 0; }
  100% { background-position: 200% 0; }
}

/* Responsive */
@media (max-width: 768px) {
  .hero-title {
    font-size: 2rem;
  }
  
  .hero-subtitle {
    font-size: 1rem;
  }
  
  .stat-card {
    height: 120px;
  }
  
  .action-btn {
    padding: 1rem;
  }
  
  .action-btn-icon {
    width: 40px;
    height: 40px;
    font-size: 1rem;
  }
}
</style>
