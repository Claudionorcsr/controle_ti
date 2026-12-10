<?php

function mapa_sequencias_id()
{
    return [
        'categorias' => ['Categoria', 'id_categoria'],
        'departamentos' => ['Departamento', 'id_depart'],
        'descartes' => ['Descarte', 'id_descarte'],
        'equipamentos' => ['Equipamento', 'id_equip'],
        'fornecedores' => ['Fornecedor', 'id_fornecedor'],
        'historicos' => ['Historico_status', 'id_historico'],
        'manutencoes' => ['Manutencao', 'id_manutencao'],
        'oms' => ['OM', 'id_om'],
        'permissoes' => ['Permissao', 'id_permissao'],
        'regionais' => ['Regional', 'id_regional'],
        'subdepartamentos' => ['SubDepartamento', 'id_subdepart']
    ];
}

function reservar_proximo_id(PDO $pdo, $recurso)
{
    $mapa = mapa_sequencias_id();
    if (!isset($mapa[$recurso])) {
        throw new InvalidArgumentException('Recurso sem sequência de ID configurada.');
    }

    [$tabela, $campoId] = $mapa[$recurso];
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS SequenciaID (
            recurso VARCHAR(32) NOT NULL PRIMARY KEY,
            ultimo_id BIGINT UNSIGNED NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );

    try {
        $pdo->beginTransaction();

        $sqlInicializar = sprintf(
            'INSERT IGNORE INTO SequenciaID (recurso, ultimo_id)
             SELECT :recurso, COALESCE(MAX(CAST(`%s` AS UNSIGNED)), 0) FROM `%s`',
            $campoId,
            $tabela
        );
        $stmt = $pdo->prepare($sqlInicializar);
        $stmt->execute([':recurso' => $recurso]);

        $stmt = $pdo->prepare(
            'SELECT ultimo_id FROM SequenciaID WHERE recurso = :recurso FOR UPDATE'
        );
        $stmt->execute([':recurso' => $recurso]);
        $ultimoId = $stmt->fetchColumn();

        if ($ultimoId === false) {
            throw new RuntimeException('Não foi possível inicializar a sequência de IDs.');
        }

        $sqlMaiorId = sprintf(
            'SELECT COALESCE(MAX(CAST(`%s` AS UNSIGNED)), 0) FROM `%s`',
            $campoId,
            $tabela
        );
        $maiorIdExistente = (int) $pdo->query($sqlMaiorId)->fetchColumn();
        $proximoId = max((int) $ultimoId, $maiorIdExistente) + 1;
        $stmt = $pdo->prepare(
            'UPDATE SequenciaID SET ultimo_id = :ultimo_id WHERE recurso = :recurso'
        );
        $stmt->execute([
            ':ultimo_id' => $proximoId,
            ':recurso' => $recurso
        ]);

        $pdo->commit();
        return $proximoId;
    } catch (Throwable $erro) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $erro;
    }
}
