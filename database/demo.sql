-- Carga opcional e não destrutiva; repetir não duplica os dados da demonstração.
BEGIN;
DO $$
DECLARE a integer; b integer; s integer; t integer; l integer;
BEGIN
  IF EXISTS (SELECT 1 FROM "Livro" WHERE "Titulo" = 'Livro de demonstracao') THEN RETURN; END IF;
  INSERT INTO "Autor" ("Nome") VALUES ('Ana Souza') RETURNING "CodAu" INTO a;
  INSERT INTO "Autor" ("Nome") VALUES ('Bruno Lima') RETURNING "CodAu" INTO b;
  INSERT INTO "Assunto" ("Descricao") VALUES ('Tecnologia') RETURNING "codAs" INTO s;
  INSERT INTO "Assunto" ("Descricao") VALUES ('Direito') RETURNING "codAs" INTO t;
  INSERT INTO "Livro" ("Titulo","Editora","Edicao","AnoPublicacao","Valor") VALUES ('Livro de demonstracao','Editora Exemplo',1,'2025',59.90) RETURNING "Codl" INTO l;
  INSERT INTO "Livro_Autor" VALUES (l,a),(l,b);
  INSERT INTO "Livro_Assunto" VALUES (l,s),(l,t);
END $$;
COMMIT;
