CREATE TABLE IF NOT EXISTS libros (
  id SERIAL PRIMARY KEY,
  autor VARCHAR(200) NOT NULL,
  titulo VARCHAR(300) NOT NULL,
  fecha_publicacion DATE NOT NULL,
  portada BYTEA
);

CREATE INDEX IF NOT EXISTS idx_libros_titulo ON libros (titulo);
CREATE INDEX IF NOT EXISTS idx_libros_autor ON libros (autor);
