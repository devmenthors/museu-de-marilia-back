## Requisitos gerais das Requests:
No Header:
```
Authorization: Bearer {seu_access_token}
Accept: application/json
Content-Type: application/json
```
- O `Authorization` só é necessário em rotas autenticadas

## Rotas não Autenticadas
- `POST` `/api/login` -> Autenticação de funcionário
    Body:
    ```
        "email": {required, email},
        "senha": {required, string}
    ```
    Responses:
    - `200`: 
        ```
        "access_token": {string}, // Deve ser incluso no Authorization: Bearer [...]
        "token_type": {Bearer},
        "funcionario": {
            // Info sobre o funcionário logado
            "funcionario_id": {id},
            "nome": {string},
            "email": {email}
        }
        ```
    - `400`:
        ```
        "success": false,
        "message": {string} // info sobre o erro
        ```

## Rotas Autenticadas

### Doadores:
- `POST` `/api/doadores` -> Criação de doadores
    Body:
        ```
            "pessoa": {required, array} {
            "nome_pessoa": {required, string},
            "cpf": {required, string},
            "email": {required, string}
        },
        "doador": {required, array} {
            "telefone": {required, string}
        }
        ```
    Responses:
    - `200`:
        ```
        "success": true,
        "doador_criado": {
            "doador_id": {integer},
            "telefone": {string},
            "funcionario_id": {integer},
            "pessoa_id": {integer}
        }
        ```
    - `400`:
        ```
        "success": false,
        "message": {string} // info sobre o erro
        ```
    - `422`:
        ```
        "message": {string}, // Erro de validação
        "errors": {
            "campo": [
                {string}
            ]
        }
        ```

### Fichas de Doação
- `GET` `/api/fichas`
    Responses:
    - `200`:
    ```
    "success": true,
    "fichasRegistro": [
        {
            // Lista de objetos FichaDoacao
        }
    ]
    ```

- `GET` `/api/fichas/{id}`
    Params:
    ```
    id {required, integer}: id da ficha de doação (ficha_doacao_id)
    ```
    Responses:
    - `200`:
    ```
    "success": true,
    "fichasRegistro": {...}
    ```
    - `500`:
    ```
    "success": false,
    "message": {string},
    ```

- `POST` `/api/fichas` -> Criação das fichas
    Body:
    ```
        // Opção 1: Doador já cadastrado (obrigatório caso o objeto "doador" não seja enviado)
        "doador_id": {required_without:doador, nullable, string}, // CPF

        // Opção 2: Cadastrar novo doador na mesma requisição (obrigatório caso "doador_id" não seja enviado)
        "doador": {required_without:doador_id, array} {
            "pessoa": {required_with:doador, array} {
                "nome_pessoa": {required_with:doador, string},
                "cpf": {required_with:doador, string},
                "email": {required_with:doador, string, email}
            },
            "doador": {required_with:doador, array} {
                "telefone": {required_with:doador, string}
            }
        },
        "nome_acervo": {required, string},
        "categoria_acervo": {required, (pintura, escultura, gravura, fotografia, artefato, arqueologico, minerais, astrologia)}, // Enum Categoria
        "estado_conservacao": {optional, (muito bom, bom, mediano, ruim, muito ruim)}, // Enum EstadoConservacao
        "qnt_itens": {optional, integer},
        "dt_incorporacao": {optional, nullable, date},
        "dt_recebimento": {optional, nullable, date},
        "confirmado_em": {optional, nullable, date},
        "cor": {optional, nullable, string},
        "largura": {optional, nullable, decimal:1,2},
        "altura": {optional, nullable, decimal:1,2},
        "descricao": {optional, nullable, string, max:50000}
    ```
    Responses:
    - `201`:
        ```
        "success": true, // ou false quando falha
        "doadorRegistrado": {bool},
        "message": "Ficha atualizada com sucesso!"
        ```
    - `400`:
        "success": false,
        "doadorRegistrado": {bool},
    - `400`:
        "success": false,
        "message": {erro},
    - `422`:
        ```
        "message": {string}, // Erro de validação
        "errors": {
            "campo": [
                {string}
            ]
        }
        ```

- `PATCH` `/api/fichas/{id}`:
    Params:
    ```
    id {required, integer}: id da ficha de doação (ficha_doacao_id)
    ```
    Body:
    ```
    "funcionario_id": {optional, integer},
    "doador_id": {optional, integer},
    "categoria_acervo": {optional, string}, // Enum Categoria
    "estado_conservacao": {optional, string}, // Enum EstadoConservacao
    "status_atual": {optional, string}, // Enum ItemStatus
    "qnt_itens": {optional, integer},
    "dt_incorporacao": {optional, date},
    "dt_recebimento": {optional, date},
    "confirmado_em": {optional, date},
    "cor": {optional, string},
    "largura": {optional, decimal:1,2},
    "altura": {optional, decimal:1,2},
    "descricao": {optional, string, max:50000}
    ```
    Responses:
    - `200`:
    ```
    "success": true // ou false caso tenha falhado,
    "criado": {
        // Objeto FichaDoacao atualizado
    }
    ```
    - `422`:
    ```
    "message": {string}, // Erro de validação
    "errors": {
        "campo": [
            {string}
        ]
    }
    ```

- `DELETE` `/api/fichas/{id}`:
    Params:
    ```
    id {required, integer}: id da ficha de doação (ficha_doacao_id)
    ```
    Responses:
    - `200`:
    ```
    "success": true,
    "ficha_deletada": {boolean|object} // objeto da ficha deletada com soft delete
    ```
    - `400`:
    ```
    "success": false,
    "message": {string}
    ```
