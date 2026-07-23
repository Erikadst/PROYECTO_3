import { defineConfig } from "vite";
import { fileURLToPath } from "node:url";

const resolvePath = (path) => fileURLToPath(new URL(path, import.meta.url));

export default defineConfig({
  base: "./",
  server: {
    host: "localhost",
    port: 5173,
    strictPort: true,
    cors: true,
    origin: "http://localhost:5173",
  },
  build: {
    emptyOutDir: true,
    manifest: true,
    rollupOptions: {
      input: {
        inicio: resolvePath("./src/assets/js/inicio.js"),
        contacto: resolvePath("./src/assets/js/contacto.js"),
        destinos: resolvePath("./src/assets/js/destinos.js"),
        destino1: resolvePath("./src/assets/js/destino1.js"),
        destino2: resolvePath("./src/assets/js/destino2.js"),
        equipo: resolvePath("./src/assets/js/equipo.js"),
        legal: resolvePath("./src/assets/js/legal.js"),
        404: resolvePath("./src/assets/js/404.js"),
      },
      output: {
        entryFileNames: "assets/[name]-[hash].js",
        chunkFileNames: "assets/[name]-[hash].js",
        assetFileNames: "assets/[name]-[hash][extname]",
      },
    },
  },
});
