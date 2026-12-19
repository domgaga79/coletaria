-- Dados totalmente ficticios. Somente banco descartavel de CI.
INSERT INTO geradores(nome,tipo,bairro,cidade) VALUES ('Escola Demo','ESCOLA','Bairro ficticio','Cidade Demo'),('Condominio Demo','CONDOMINIO','Bairro ficticio','Cidade Demo');
INSERT INTO materiais(nome,unidade,valor_referencia_kg) VALUES ('Papel reciclavel','kg',0.80),('Plastico PET','kg',1.50),('Aluminio','kg',5.00);

SET @g=(SELECT MIN(id) FROM geradores);
SET @g2=(SELECT MAX(id) FROM geradores);
INSERT INTO agendamentos (gerador_id,data_agendada,periodo,status) VALUES (@g,DATE_ADD(CURRENT_DATE,INTERVAL 1 DAY),'MANHA','AGENDADO'),(@g2,CURRENT_DATE,'TARDE','COLETADO');
INSERT INTO coletas (gerador_id,data_coleta,status,responsavel,total_kg,valor_estimado) VALUES (@g2,CURRENT_DATE,'REGISTRADA','Operador Demo',42.5,64.00);
