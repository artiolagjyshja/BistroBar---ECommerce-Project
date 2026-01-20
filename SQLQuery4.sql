﻿CREATE TABLE [dbo].[Fatura](
	[FatureID] [int] NOT NULL,
	[TipiFatures] [bit] NOT NULL,
	[MetodaPageses] [bit] NOT NULL,
	[Totali] [float] NOT NULL,
	[DateKrijimi] [datetime] NOT NULL
) ON [PRIMARY];

CREATE TABLE [dbo].[Kategori](
	[KategoriID] [int] NOT NULL,
	[EmriKategorise] [nchar](10) NOT NULL
) ON [PRIMARY];

CREATE TABLE [dbo].[Klienti](
	[KlientID] [int] NOT NULL,
	[Emri] [nchar](10) NOT NULL,
	[Mbiemri] [nchar](10) NOT NULL,
	[Email] [nvarchar](50) NOT NULL,
	[Password] [nvarchar](50) NOT NULL,
	[Adresa] [nvarchar](50) NOT NULL,
	[Phone] [nchar](10) NOT NULL
) ON [PRIMARY];

CREATE TABLE [dbo].[Magazina](
	[MagazinaID] [int] NOT NULL,
	[SasiaAktuale] [int] NOT NULL,
	[DataPerditesimit] [datetime] NOT NULL
) ON [PRIMARY];

CREATE TABLE [dbo].[Porosi](
	[PorosiID] [int] NOT NULL,
	[DataPorosise] [datetime] NOT NULL,
	[Statusi] [bit] NOT NULL,
	[Pershkrim] [text] NOT NULL
) ON [PRIMARY] TEXTIMAGE_ON [PRIMARY];

CREATE TABLE [dbo].[Produkt](
	[ProduktID] [int] NOT NULL,
	[Emer] [nchar](10) NOT NULL,
	[Cmimi] [float] NOT NULL,
	[Sasia] [int] NOT NULL,
	[Aktiv] [bit] NOT NULL,
	[Pershkrim] [nchar](10) NOT NULL
) ON [PRIMARY];

CREATE TABLE [dbo].[Punonjes](
	[PunonjesID] [int] NOT NULL,
	[Emri] [nchar](10) NOT NULL,
	[Mbiemri] [nchar](10) NOT NULL,
	[Phone] [char](10) NOT NULL,
	[Email] [nvarchar](50) NOT NULL,
	[Password] [nvarchar](50) NOT NULL,
	[Pozicioni] [bit] NOT NULL
) ON [PRIMARY];
