create table
    if not exists client (
        id integer primary key generated always as identity,
        nom varchar(50) not null,
        prenom varchar(50) not null,
        telephone varchar(50) not null unique,
        email varchar(100),
        ville varchar(50),
        date_permis date,
        source varchar(50),
        remarque varchar(255)
    );

create table
    if not exists vehicule (
        id integer primary key generated always as identity,
        immatriculation varchar(50) not null unique,
        marque varchar(50) not null,
        modele varchar(50) not null,
        prix_jour_centimes integer not null check (prix_jour_centimes between 20000 and 80000),
        annee integer,
        carburant varchar(50),
        couleur varchar(50),
        kilometrage integer
    );

create table
    if not exists entretien (
        id integer primary key generated always as identity,
        vehicule_id integer references vehicule (id) on delete cascade not null,
        type varchar(50) not null,
        date_prevue date not null,
        cout_centimes integer check (cout_centimes >= 0) default 0 not null,
        date_realisee date,
        detail varchar(255)
    );

create table
    if not exists reservation (
        id integer primary key generated always as identity,
        client_id integer not null references client (id) on delete cascade,
        vehicule_id integer references vehicule (id) not null,
        date_debut date not null,
        date_fin date not null check (date_fin > date_debut),
        prix_jour_centimes integer not null check (prix_jour_centimes between 20000 and 80000),
        caution_centimes integer not null check (caution_centimes between 0 and 500000) default 0,
        statut varchar(50) not null default 'en_attente' check (
            statut in (
                'en_attente',
                'confirmee',
                'en_cours',
                'terminee',
                'annulee'
            )
        ),
        note varchar(255),
        unique (client_id, date_debut)
    );

create table
    if not exists paiement (
        id integer primary key generated always as identity,
        reservation_id integer not null references reservation (id) on delete cascade,
        date_paiement date not null,
        montant_centimes integer not null check (montant_centimes > 0),
        mode varchar(50) not null
    );