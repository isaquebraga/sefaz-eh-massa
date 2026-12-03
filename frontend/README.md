# Frontend — Sefaz é Massa!

Interface em Vue 3 + Vite. Veja o [README principal](../README.md) para a visão geral do projeto.

## Rodando sem Docker

```bash
npm install
cp .env.example .env   # ajuste VITE_API_URL se necessário
npm run dev
```

## Build de produção

```bash
npm run build
```

Sem `VITE_API_URL`, o build de produção usa o backend do Render.
