# OficinaOS

Sistema de ordens de serviço com diagnóstico assistido para oficina de motos.

Eu trabalhei como mecânico de motos e bicicletas e hoje estudo Ciência da Computação na UNIPÊ. Este projeto junta esses dois mundos: é a ferramenta que eu queria ter tido na oficina, construída por quem conhece o problema dos dois lados.

## O problema

Numa oficina pequena, o diagnóstico mora na cabeça do mecânico. Quando ele falta, o conhecimento falta junto. O cliente relata um sintoma, e a ordem de checagem depende só da memória de quem está atendendo. Orçamento vai no papel ou no WhatsApp, sem histórico da moto.

## A ideia

O OficinaOS registra clientes, motos e ordens de serviço — e o diferencial é o **diagnóstico assistido**: uma base de conhecimento de sintomas e causas prováveis, alimentada pela experiência real de oficina. Ao abrir uma ordem de serviço, o sistema sugere o que verificar primeiro, na ordem que um mecânico experiente verificaria.

## Funcionalidades planejadas

- [ ] Cadastro de clientes e motos (modelo, ano, placa)
- [ ] Abertura de ordem de serviço com sintomas relatados e status
- [ ] Histórico de serviços por moto
- [ ] Base de conhecimento de diagnóstico: sintomas, causas prováveis e ordem de checagem
- [ ] Sugestão automática de checagem ao abrir a OS
- [ ] Orçamento com peças e mão de obra, com link de aprovação para o cliente

## Tecnologias

- PHP
- MySQL
- Bootstrap 5

## Status

Em desenvolvimento. Estou construindo em etapas, com commits frequentes, e documentando as decisões aqui no README conforme o projeto evolui.
