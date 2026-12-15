<?php

namespace App\Controllers;

use App\Libraries\AccessControl;
use App\Models\LiquidacionesModel;
use App\Models\PlanesModel;
use App\Models\SociosModel;
use App\Models\PagosModel;
use App\Models\SociosPlanesModel;

class Liquidaciones extends BaseController
{
    protected $liquidaciones;
    protected $sesion;
    protected $socios;
    protected $pagos;
    protected $sociosPlanes;

    public function __construct()
    {
        $this->liquidaciones = new LiquidacionesModel();
        $this->sesion = session();
        $this->socios = new SociosModel();
        $this->pagos = new PagosModel();
        $this->sociosPlanes = new SociosPlanesModel();
    }

    public function index($activo = 1)
    {
        if (!isset($this->sesion->id_usuario)) {
            return redirect()->to(base_url() . 'public/login');
        }

        $liquidaciones = $this->liquidaciones->where('activo', $activo)->findAll();

        $context = [
            'liquidaciones' => $liquidaciones,
            'titulo' => "Gestión de Liquidaciones",
            'pagname' => "Gestion/liquidaciones"
        ];

        echo view('panel/header', $context);
        echo view('liquidaciones/listado', $context);
        echo view('panel/footer');
    }

    public function nuevo()
    {
        if (!isset($this->sesion->id_usuario)) {
            return redirect()->to(base_url() . 'public/login');
        }

        $planes = (new PlanesModel())->where('activo', 1)->findAll();
        $context = [
            'planes' => $planes,
            'planSeleccionado' => old('id_plan', ''),
            'montoTotal' => old('monto', ''),
            'fechaLiquidacion' => old('fecha_liquidacion', date('Y-m-d')),
            'fechaVencimiento' => old('fecha_vencimiento', ''),
            'titulo' => "Nueva Liquidacion",
        ];

        echo view('panel/header', $context);
        echo view('liquidaciones/nuevo', $context);
        echo view('panel/footer');
    }

    public function guardar()
    {
        if (!isset($this->sesion->id_usuario)) {
            return redirect()->to(base_url() . 'public/login');
        }

        $plan = $this->obtenerPlanPost();
        if ($plan === null) {
            return redirect()->back()->withInput()
                ->with('error', 'Debes seleccionar un plan válido y activo.');
        }

        $monto = filter_var($this->request->getPost('monto'), FILTER_VALIDATE_FLOAT);
        if ($monto === false || $monto <= 0) {
            return redirect()->back()->withInput()
                ->with('error', 'El monto debe ser mayor a 0.');
        }

        $fechaLiquidacion = $this->validarFechaPost('fecha_liquidacion', true);
        if ($fechaLiquidacion === false) {
            return redirect()->back()->withInput()
                ->with('error', 'Debes ingresar una fecha de liquidación válida.');
        }

        $fechaVencimiento = $this->validarFechaPost('fecha_vencimiento', false);
        if ($fechaVencimiento === false) {
            return redirect()->back()->withInput()
                ->with('error', 'La fecha de vencimiento no es válida.');
        }

        $montoRedondeado = round((float) $monto, 2);

        if ($this->existeLiquidacionSimilar((int) $plan['id'], $fechaVencimiento, $montoRedondeado, $fechaLiquidacion)) {
            return redirect()->back()->withInput()
                ->with('error', 'Ya existe una liquidación activa similar para el plan "' . $plan['nombre'] . '".');
        }

        $datos = [
            'nombre' => $plan['nombre'],
            'monto' => $montoRedondeado,
            'fecha_vencimiento' => $fechaVencimiento,
            'id_plan' => (int) $plan['id'],
            'nombre_plan' => $plan['nombre'],
            'activo' => 1,
        ];

        if ($this->soportaColumnaFechaLiquidacion()) {
            $datos['fecha_liquidacion'] = $fechaLiquidacion;
        }

        $this->liquidaciones->insert($datos);

        return redirect()->to(base_url() . 'public/liquidaciones/');
    }

    public function borrar($id)
    {
        if (!isset($this->sesion->id_usuario)) {
            return redirect()->to(base_url() . 'public/login');
        }

        $this->liquidaciones->delete($id);
        return redirect()->to(base_url() . 'public/liquidaciones/');
    }

    public function editar($id)
    {
        if (!isset($this->sesion->id_usuario)) {
            return redirect()->to(base_url() . 'public/login');
        }

        $liquidacion = $this->liquidaciones->where('id', $id)->findAll();
        if ($liquidacion === []) {
            return redirect()->to(base_url('public/liquidaciones'))
                ->with('error', 'La liquidación no existe.');
        }

        $planes = (new PlanesModel())->where('activo', 1)->findAll();
        $fechaLiqActual = $liquidacion[0]['fecha_liquidacion']
            ?? $liquidacion[0]['fecha_alta']
            ?? date('Y-m-d');

        $context = [
            'liquidacion' => $liquidacion,
            'planes' => $planes,
            'planSeleccionado' => old('id_plan', $liquidacion[0]['id_plan'] ?? ''),
            'montoTotal' => old('monto', $liquidacion[0]['monto']),
            'fechaLiquidacion' => old('fecha_liquidacion', substr((string) $fechaLiqActual, 0, 10)),
            'fechaVencimiento' => old('fecha_vencimiento', substr((string) ($liquidacion[0]['fecha_vencimiento'] ?? ''), 0, 10)),
            'titulo' => "Edición liquidacion",
            'pagname' => 'Gestión/Edición liquidacion'
        ];

        echo view('panel/header', $context);
        echo view('liquidaciones/editar', $context);
        echo view('panel/footer');
    }

    public function actualizar($id)
    {
        if (!isset($this->sesion->id_usuario)) {
            return redirect()->to(base_url() . 'public/login');
        }

        $liquidacionExistente = $this->liquidaciones->find($id);
        if (!$liquidacionExistente) {
            return redirect()->to(base_url('public/liquidaciones'))
                ->with('error', 'La liquidación no existe.');
        }

        $plan = $this->obtenerPlanPost();
        if ($plan === null) {
            return redirect()->back()->withInput()
                ->with('error', 'Debes seleccionar un plan válido y activo.');
        }

        $monto = filter_var($this->request->getPost('monto'), FILTER_VALIDATE_FLOAT);
        if ($monto === false || $monto <= 0) {
            return redirect()->back()->withInput()
                ->with('error', 'El monto debe ser mayor a 0.');
        }

        $fechaLiquidacion = $this->validarFechaPost('fecha_liquidacion', true);
        if ($fechaLiquidacion === false) {
            return redirect()->back()->withInput()
                ->with('error', 'Debes ingresar una fecha de liquidación válida.');
        }

        $fechaVencimiento = $this->validarFechaPost('fecha_vencimiento', false);
        if ($fechaVencimiento === false) {
            return redirect()->back()->withInput()
                ->with('error', 'La fecha de vencimiento no es válida.');
        }

        $montoRedondeado = round((float) $monto, 2);

        if ($this->existeLiquidacionSimilar((int) $plan['id'], $fechaVencimiento, $montoRedondeado, $fechaLiquidacion, (int) $id)) {
            return redirect()->back()->withInput()
                ->with('error', 'Ya existe otra liquidación activa similar para el plan "' . $plan['nombre'] . '".');
        }

        $datos = [
            'nombre' => $plan['nombre'],
            'monto' => $montoRedondeado,
            'fecha_vencimiento' => $fechaVencimiento,
            'id_plan' => (int) $plan['id'],
            'nombre_plan' => $plan['nombre'],
        ];

        if ($this->soportaColumnaFechaLiquidacion()) {
            $datos['fecha_liquidacion'] = $fechaLiquidacion;
        }

        $this->liquidaciones->update($id, $datos);

        return redirect()->to(base_url() . 'public/liquidaciones/');
    }

    private function obtenerPlanPost(): ?array
    {
        $idPlan = $this->request->getPost('id_plan');
        if (!is_scalar($idPlan) || !ctype_digit((string) $idPlan) || (int) $idPlan < 1) {
            return null;
        }

        $plan = (new PlanesModel())
            ->where('activo', 1)
            ->find((int) $idPlan);

        return $plan ?: null;
    }

    /**
     * @return string|null|false Devuelve 'Y-m-d', null si es opcional y vacío, o false si es inválida/obligatoria faltante.
     */
    private function validarFechaPost(string $campo, bool $obligatoria)
    {
        $valor = trim((string) $this->request->getPost($campo));
        if ($valor === '') {
            return $obligatoria ? false : null;
        }

        $fecha = \DateTime::createFromFormat('!Y-m-d', $valor);
        if (!$fecha || $fecha->format('Y-m-d') !== $valor) {
            return false;
        }

        return $fecha->format('Y-m-d');
    }

    private function soportaColumnaFechaLiquidacion(): bool
    {
        $allowedFields = $this->liquidaciones->allowedFields ?? [];
        if (in_array('fecha_liquidacion', $allowedFields, true)) {
            return true;
        }

        $db = \Config\Database::connect();
        $tabla = $this->liquidaciones->table ?? 'liquidaciones';
        return $db->fieldExists('fecha_liquidacion', $tabla);
    }

    private function existeLiquidacionSimilar(
        int $idPlan,
        ?string $fechaVencimiento,
        float $monto,
        ?string $fechaLiquidacion = null,
        ?int $excluirId = null
    ): bool {
        $query = $this->liquidaciones
            ->where('id_plan', $idPlan)
            ->where('activo', 1);

        if ($excluirId !== null) {
            $query->where('id !=', $excluirId);
        }

        if ($fechaVencimiento !== null) {
            $query->where('fecha_vencimiento', $fechaVencimiento);
        } elseif ($fechaLiquidacion !== null && $this->soportaColumnaFechaLiquidacion()) {
            $query->where('fecha_liquidacion', $fechaLiquidacion);
        } else {
            $query->where('monto', $monto);
        }

        return $query->first() !== null;
    }

    /**
     * Devuelve una fecha normalizada 'Y-m-d' o null si no es válida.
     */
    private function normalizarSoloFecha($valor): ?string
    {
        if (empty($valor)) {
            return null;
        }

        $texto = trim((string) $valor);
        if ($texto === '' || str_starts_with($texto, '0000-00-00')) {
            return null;
        }

        $ts = strtotime($texto);
        if ($ts === false) {
            return null;
        }

        $fecha = date('Y-m-d', $ts);
        // Evita años corruptos tipo '0323-02-23'
        $anio = (int) substr($fecha, 0, 4);
        if ($anio < 1900 || $anio > 2100) {
            return null;
        }

        return $fecha;
    }

    /**
     * Obtiene la fecha de aplicación/emisión de la liquidación para decidir si corresponde al socio.
     * Prioriza `fecha_liquidacion`, luego `fecha_vencimiento`, y por último `fecha_alta`.
     */
    private function fechaAplicacionLiquidacion(array $liquidacion): ?string
    {
        return $this->normalizarSoloFecha($liquidacion['fecha_liquidacion'] ?? null)
            ?? $this->normalizarSoloFecha($liquidacion['fecha_vencimiento'] ?? null)
            ?? $this->normalizarSoloFecha($liquidacion['fecha_alta'] ?? null);
    }

    public function listado_socio($idSocio)
    {
        if (!isset($this->sesion->id_usuario)) {
            return redirect()->to(base_url() . 'public/login');
        }

        $socio = $this->socios->find($idSocio);
        if (!$socio) {
            return redirect()->to(base_url('public/socios'))
                ->with('error', 'El socio no existe');
        }

        $fechaAltaSocio = $this->normalizarSoloFecha(
            $socio['fecha_alta'] ?? $socio['created_at'] ?? null
        );

        $planesSocio = $this->sociosPlanes
            ->where('id_socio', $idSocio)
            ->findAll();

        $idsPlanesSocio = array_map(
            'intval',
            array_column($planesSocio, 'id_plan')
        );

        $liquidaciones = $this->liquidaciones->where('activo', 1)->findAll();

        $liquidaciones = array_values(array_filter(
            $liquidaciones,
            function (array $liquidacion) use ($idsPlanesSocio, $fechaAltaSocio): bool {
                $idPlan = (int) ($liquidacion['id_plan'] ?? 0);
                if ($idPlan <= 0 || !in_array($idPlan, $idsPlanesSocio, true)) {
                    return false;
                }

                if ($fechaAltaSocio === null) {
                    return true;
                }

                $fechaAplicacion = $this->fechaAplicacionLiquidacion($liquidacion);
                if ($fechaAplicacion === null) {
                    return false;
                }

                // Solo liquidaciones cuya fecha de aplicación sea igual o posterior al alta del socio
                return $fechaAplicacion >= $fechaAltaSocio;
            }
        ));

        $pagos = $this->pagos
            ->select('pagos.*, recaudadores.nombre AS recaudador_nombre, recaudadores.apellido AS recaudador_apellido')
            ->join('recaudadores', 'recaudadores.id = pagos.id_recaudador', 'left')
            ->where('id_socio', $idSocio)
            ->orderBy('fecha_pago', 'DESC')
            ->findAll();

        $hoy = date('Y-m-d');
        $historial = [];
        foreach ($liquidaciones as $liq) {
            $pagosLiquidacion = array_filter(
                $pagos,
                fn($p) => (int) $p['id_liquidacion'] === (int) $liq['id']
            );
            $totalPagado = round(
                array_sum(array_map(
                    static fn($p) => (float) $p['monto'],
                    $pagosLiquidacion
                )),
                2
            );
            $montoLiquidacion = (float) $liq['monto'];
            $saldoPendiente = max(0, round($montoLiquidacion - $totalPagado, 2));
            $pago = $pagosLiquidacion ? reset($pagosLiquidacion) : null;

            $fechaImpacto = $liq['fecha_liquidacion'] ?? $liq['fecha_alta'] ?? null;
            $fechaImpactoNorm = !empty($fechaImpacto)
                ? date('Y-m-d', strtotime((string) $fechaImpacto))
                : null;

            $fechaVenc = !empty($liq['fecha_vencimiento'])
                ? date('Y-m-d', strtotime((string) $liq['fecha_vencimiento']))
                : null;

            $impactoVigente = ($fechaImpactoNorm === null) || ($fechaImpactoNorm <= $hoy);

            if ($saldoPendiente <= 0) {
                $estado = 'Pagado';
            } elseif (!$impactoVigente) {
                $estado = 'Pendiente (futura)';
            } elseif ($fechaVenc !== null && $fechaVenc < $hoy) {
                $estado = 'Pago vencido';
            } elseif ($totalPagado > 0 && $totalPagado < $montoLiquidacion) {
                $estado = 'Pago parcial';
            } else {
                $estado = 'Pendiente';
            }

            $historial[] = [
                'liquidacion' => $liq,
                'pago' => $pago,
                'total_pagado' => $totalPagado,
                'saldo_pendiente' => $saldoPendiente,
                'estado' => $estado
            ];
        }

        $context = [
            'titulo' => "Liquidaciones del socio",
            'historial' => $historial,
            'idSocio' => $idSocio,
            'socio' => $socio,
            'puedePagar' => (new AccessControl())
                ->canPerform((int) $this->sesion->id_usuario, 'pagos', 'crear'),
        ];

        echo view('panel/header', $context);
        echo view('liquidaciones/listado_socio', $context);
        echo view('panel/footer');
    }
}