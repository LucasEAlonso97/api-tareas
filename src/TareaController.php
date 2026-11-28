<?php
declare(strict_types=1);

namespace App;

use PDO;

final class TareaController
{
    public function __construct(private PDO $db) {}

    /** GET /tareas?completada=1&q=texto */
    public function index(): void
    {
        $sql = 'SELECT * FROM tareas WHERE 1=1';
        $args = [];

        if (isset($_GET['completada'])) {
            $sql .= ' AND completada = :c';
            $args[':c'] = filter_var($_GET['completada'], FILTER_VALIDATE_BOOLEAN) ? 1 : 0;
        }
        if (!empty($_GET['q'])) {
            $sql .= ' AND (titulo LIKE :q1 OR descripcion LIKE :q2)';
            $args[':q1'] = $args[':q2'] = '%' . $_GET['q'] . '%';
        }
        $sql .= ' ORDER BY id DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($args);
        Http::json(array_map([$this, 'format'], $stmt->fetchAll()));
    }

    /** GET /tareas/{id} */
    public function show(string $id): void
    {
        Http::json($this->format($this->find($id)));
    }

    /** POST /tareas */
    public function store(): void
    {
        $data = $this->validate(Http::body(), parcial: false);

        $stmt = $this->db->prepare(
            'INSERT INTO tareas (titulo, descripcion, completada) VALUES (:t, :d, :c)'
        );
        $stmt->execute([
            ':t' => $data['titulo'],
            ':d' => $data['descripcion'] ?? '',
            ':c' => (int) ($data['completada'] ?? false),
        ]);

        $tarea = $this->find($this->db->lastInsertId());
        header('Location: /tareas/' . $tarea['id']);
        Http::json($this->format($tarea), 201);
    }

    /** PUT/PATCH /tareas/{id} */
    public function update(string $id): void
    {
        $this->find($id);
        $data = $this->validate(Http::body(), parcial: true);

        if ($data) {
            $sets = [];
            $args = [':id' => (int) $id];
            foreach ($data as $campo => $valor) {
                $sets[] = "$campo = :$campo";
                $args[":$campo"] = is_bool($valor) ? (int) $valor : $valor;
            }
            $sets[] = 'actualizada_en = NOW()';
            $this->db->prepare('UPDATE tareas SET ' . implode(', ', $sets) . ' WHERE id = :id')
                     ->execute($args);
        }

        Http::json($this->format($this->find($id)));
    }

    /** DELETE /tareas/{id} */
    public function destroy(string $id): void
    {
        $this->find($id);
        $this->db->prepare('DELETE FROM tareas WHERE id = :id')->execute([':id' => (int) $id]);
        Http::json(null, 204);
    }

    // ---------- helpers ----------

    private function find(string $id): array
    {
        if (!ctype_digit($id)) {
            throw new HttpException(400, 'El id debe ser numérico');
        }
        $stmt = $this->db->prepare('SELECT * FROM tareas WHERE id = :id');
        $stmt->execute([':id' => (int) $id]);
        return $stmt->fetch() ?: throw new HttpException(404, "No existe la tarea $id");
    }

    /** Valida y devuelve solo los campos permitidos. */
    private function validate(array $in, bool $parcial): array
    {
        $errores = [];
        $out = [];

        if (array_key_exists('titulo', $in)) {
            $t = is_string($in['titulo']) ? trim($in['titulo']) : '';
            if ($t === '' || mb_strlen($t) > 200) {
                $errores['titulo'] = 'Debe ser un texto de 1 a 200 caracteres';
            } else {
                $out['titulo'] = $t;
            }
        } elseif (!$parcial) {
            $errores['titulo'] = 'Es obligatorio';
        }

        if (array_key_exists('descripcion', $in)) {
            if (!is_string($in['descripcion']) || mb_strlen($in['descripcion']) > 2000) {
                $errores['descripcion'] = 'Debe ser un texto de hasta 2000 caracteres';
            } else {
                $out['descripcion'] = trim($in['descripcion']);
            }
        }

        if (array_key_exists('completada', $in)) {
            if (!is_bool($in['completada'])) {
                $errores['completada'] = 'Debe ser true o false';
            } else {
                $out['completada'] = $in['completada'];
            }
        }

        if ($errores) {
            throw new HttpException(422, 'Datos inválidos', $errores);
        }
        return $out;
    }

    private function format(array $row): array
    {
        $row['id'] = (int) $row['id'];
        $row['completada'] = (bool) $row['completada'];
        return $row;
    }
}
