# TJSDB
Tommy John Surgery Medical Database

A project for RDBMS design, covering ER models and the relational schema for players, surgery cases, surgeons, injury records and rehabilitation.

## Data Source

Tommy John surgery data comes from the public [Tommy John Surgery List](https://docs.google.com/spreadsheets/d/1gQujXQQGOVNaiuwSN680Hq-FDVsCwvN-3AazykOBON0/edit#gid=0) (@MLBPlayerAnalys), maintained by Jon Roegele. The spreadsheet was found through the references of the Wikipedia article [List of baseball players who underwent Tommy John surgery](https://en.wikipedia.org/wiki/List_of_baseball_players_who_underwent_Tommy_John_surgery).

## ER Model

### Chen's notation
![ER model in Chen's notation](images/er_model_chen.png)

### Min/max notation (Abrial)
![ER model with min/max constraints](images/er_model_minmax.png)

### Cardinality ratios
![ER model with cardinality ratios](images/er_model_cardinality.png)

## Relational Model

### UML with crow's foot notation
![Relational model in crow's foot notation](images/relational_model_crows_foot.png)

### UML with OMT notation
![Relational model in OMT notation](images/relational_model_omt.png)

## Relational Schema
![Relational schema](images/relational_schema.png)
