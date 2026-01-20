USE [BistroSite];
GO

CREATE TABLE [dbo].[Fature](
    [FatureID] [int] PRIMARY KEY NOT NULL,
    [TipiFatures] [bit] NOT NULL,
    [MetodaPageses] [bit] NOT NULL,
    [Totali] [float] NOT NULL,
    [DateKrijimi] [datetime] NOT NULL
);

CREATE TABLE [dbo].[Kategori](
    [KategoriID] [int] PRIMARY KEY NOT NULL,
    [EmriKategorise] [nvarchar](50) NOT NULL
);

CREATE TABLE [dbo].[Klienti](
    [KlientID] [int] PRIMARY KEY NOT NULL,
    [Emri] [nvarchar](50) NOT NULL,
    [Mbiemri] [nvarchar](50) NOT NULL,
    [Email] [nvarchar](50) NOT NULL,
    [Password] [nvarchar](50) NOT NULL,
    [Adresa] [nvarchar](50) NOT NULL,
    [Phone] [nvarchar](20) NOT NULL
);

CREATE TABLE [dbo].[Produkt](
    [ProduktID] [int] PRIMARY KEY NOT NULL,
    [KategoriID] [int] NOT NULL, -- Lidhja me kategorine
    [Emer] [nvarchar](100) NOT NULL,
    [Cmimi] [decimal](10, 2) NOT NULL,
    [Sasia] [int] NOT NULL,
    [Aktiv] [bit] NOT NULL DEFAULT 1,
    [Pershkrim] [nvarchar](max) NULL,
    CONSTRAINT FK_Produkt_Kategori FOREIGN KEY (KategoriID) REFERENCES [dbo].[Kategori](KategoriID)
);

CREATE TABLE [dbo].[Porosi](
    [PorosiID] [int] PRIMARY KEY NOT NULL,
    [KlientID] [int] NOT NULL,
    [FatureID] [int] NULL,
    [DataPorosise] [datetime] DEFAULT GETDATE(),
    [Statusi] [nvarchar](50) NOT NULL, -- p.sh. 'Ne proces', 'E dorezuar'
    [AdresaDorezimit] [nvarchar](255) NULL,
    CONSTRAINT FK_Porosi_Klienti FOREIGN KEY (KlientID) REFERENCES [dbo].[Klienti](KlientID),
    CONSTRAINT FK_Porosi_Fatura FOREIGN KEY (FatureID) REFERENCES [dbo].[Fature](FatureID)
);

CREATE TABLE [dbo].[PorosiDetaje](
    [PorosiDetajeID] [int] PRIMARY KEY IDENTITY(1,1),
    [PorosiID] [int] NOT NULL,
    [ProduktID] [int] NOT NULL,
    [Sasia] [int] NOT NULL,
    [CmimiNjesi] [decimal](10, 2) NOT NULL,
    CONSTRAINT FK_Detaje_Porosi FOREIGN KEY (PorosiID) REFERENCES [dbo].[Porosi](PorosiID),
    CONSTRAINT FK_Detaje_Produkt FOREIGN KEY (ProduktID) REFERENCES [dbo].[Produkt](ProduktID)
);

CREATE TABLE [dbo].[Punonjes](
    [PunonjesID] [int] PRIMARY KEY NOT NULL,
    [Emri] [nvarchar](50) NOT NULL,
    [Mbiemri] [nvarchar](50) NOT NULL,
    [Phone] [varchar](20) NOT NULL,
    [Email] [nvarchar](50) NOT NULL,
    [Password] [nvarchar](50) NOT NULL,
    [Roli] [nvarchar](50) NOT NULL -- p.sh. 'Admin', 'Kamarier', 'Shofer'
);

CREATE TABLE [dbo].[Furnizime](
    [FurnizimID] [int] PRIMARY KEY IDENTITY(1,1),
    [ProduktID] [int] NOT NULL,
    [Sasia] [int] NOT NULL, -- Sa njësi erdhën
    [CmimiBlerjes] [decimal](10, 2) NOT NULL, -- Çmimi me të cilin e bleu restoranti
    [DataFurnizimit] [datetime] DEFAULT GETDATE(),
    [DataSkadences] [date] NULL,
    CONSTRAINT FK_Furnizime_Produkt FOREIGN KEY (ProduktID) REFERENCES [dbo].[Produkt](ProduktID)
);
GO