--
-- PostgreSQL database dump
--

\restrict TT5HPdiwrftEJ2EzUIiCKjWKKyh3TOxnnBLGzHgCGMX6yQrubh8SrgQKg2uzhOZ

-- Dumped from database version 18.4
-- Dumped by pg_dump version 18.6

-- DISINKRONKAN dengan use case Pelanggan, Admin, Resepsionis, dan Karyawan (lihat catatan perubahan).
-- Started on 2026-11-25 14:40:51

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- TOC entry 4 (class 2615 OID 2200)
-- Name: public; Type: SCHEMA; Schema: -; Owner: pg_database_owner
--

CREATE SCHEMA public;


ALTER SCHEMA public OWNER TO pg_database_owner;

--
-- TOC entry 5373 (class 0 OID 0)
-- Dependencies: 4
-- Name: SCHEMA public; Type: COMMENT; Schema: -; Owner: pg_database_owner
--

COMMENT ON SCHEMA public IS 'standard public schema';


SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- TOC entry 259 (class 1259 OID 33422)
-- Name: biaya_tambahan; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.biaya_tambahan (
    id_biaya integer NOT NULL,
    id_reservasi integer NOT NULL,
    jenis character varying(40) NOT NULL,
    keterangan character varying(300),
    jumlah numeric(12,2) NOT NULL,
    status character varying(30) DEFAULT 'Belum Dibayar'::character varying NOT NULL,
    metode_pembayaran character varying(30),
    bukti_pembayaran character varying(255),
    waktu_pembayaran timestamp without time zone,
    catatan_verifikasi character varying(300),
    dibuat_oleh character varying(20) DEFAULT 'sistem'::character varying NOT NULL,
    tanggal_dibuat timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    diverifikasi_oleh integer,
    waktu_verifikasi timestamp without time zone,
    CONSTRAINT biaya_tambahan_jumlah_check CHECK ((jumlah > (0)::numeric)),
    CONSTRAINT biaya_tambahan_status_check CHECK (((status)::text = ANY ((ARRAY['Belum Dibayar'::character varying, 'Menunggu Verifikasi'::character varying, 'Lunas'::character varying, 'Ditolak'::character varying])::text[])))
);


ALTER TABLE public.biaya_tambahan OWNER TO postgres;

--
-- TOC entry 258 (class 1259 OID 33421)
-- Name: biaya_tambahan_id_biaya_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.biaya_tambahan_id_biaya_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.biaya_tambahan_id_biaya_seq OWNER TO postgres;

--
-- TOC entry 5374 (class 0 OID 0)
-- Dependencies: 258
-- Name: biaya_tambahan_id_biaya_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.biaya_tambahan_id_biaya_seq OWNED BY public.biaya_tambahan.id_biaya;


--
-- TOC entry 251 (class 1259 OID 33338)
-- Name: checkin_log; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.checkin_log (
    id_checkin bigint NOT NULL,
    id_reservasi integer NOT NULL,
    jenis_identitas character varying(20) NOT NULL,
    nomor_identitas character varying(40) NOT NULL,
    nama_sesuai boolean DEFAULT true NOT NULL,
    nomor_kamar character varying(20),
    jumlah_kunci integer DEFAULT 1 NOT NULL,
    catatan text,
    petugas character varying(100),
    waktu timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


ALTER TABLE public.checkin_log OWNER TO postgres;

--
-- TOC entry 250 (class 1259 OID 33337)
-- Name: checkin_log_id_checkin_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.checkin_log_id_checkin_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.checkin_log_id_checkin_seq OWNER TO postgres;

--
-- TOC entry 5375 (class 0 OID 0)
-- Dependencies: 250
-- Name: checkin_log_id_checkin_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.checkin_log_id_checkin_seq OWNED BY public.checkin_log.id_checkin;


--
-- TOC entry 255 (class 1259 OID 33371)
-- Name: checkout_log; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.checkout_log (
    id_checkout bigint NOT NULL,
    id_reservasi integer NOT NULL,
    total_awal numeric(14,2) DEFAULT 0 NOT NULL,
    layanan_tambahan numeric(14,2) DEFAULT 0 NOT NULL,
    biaya_lain numeric(14,2) DEFAULT 0 NOT NULL,
    ket_biaya_lain text,
    pajak numeric(14,2) DEFAULT 0 NOT NULL,
    biaya_service numeric(14,2) DEFAULT 0 NOT NULL,
    total_tambahan numeric(14,2) DEFAULT 0 NOT NULL,
    total_akhir numeric(14,2) DEFAULT 0 NOT NULL,
    metode_tagih character varying(30),
    status_tagih character varying(20) DEFAULT 'Tidak Ada'::character varying NOT NULL,
    petugas character varying(100),
    waktu timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    denda_kerusakan numeric(14,2) DEFAULT 0 NOT NULL
);


ALTER TABLE public.checkout_log OWNER TO postgres;

--
-- TOC entry 254 (class 1259 OID 33370)
-- Name: checkout_log_id_checkout_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.checkout_log_id_checkout_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.checkout_log_id_checkout_seq OWNER TO postgres;

--
-- TOC entry 5376 (class 0 OID 0)
-- Dependencies: 254
-- Name: checkout_log_id_checkout_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.checkout_log_id_checkout_seq OWNED BY public.checkout_log.id_checkout;


--
-- TOC entry 240 (class 1259 OID 33166)
-- Name: detail_invoice; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.detail_invoice (
    id_detail_invoice integer NOT NULL,
    id_invoice integer,
    keterangan character varying(150),
    jumlah integer DEFAULT 1 NOT NULL,
    harga_satuan numeric(12,2) NOT NULL,
    subtotal numeric(12,2) NOT NULL
);


ALTER TABLE public.detail_invoice OWNER TO postgres;

--
-- TOC entry 239 (class 1259 OID 33165)
-- Name: detail_invoice_id_detail_invoice_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.detail_invoice_id_detail_invoice_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.detail_invoice_id_detail_invoice_seq OWNER TO postgres;

--
-- TOC entry 5377 (class 0 OID 0)
-- Dependencies: 239
-- Name: detail_invoice_id_detail_invoice_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.detail_invoice_id_detail_invoice_seq OWNED BY public.detail_invoice.id_detail_invoice;


--
-- TOC entry 236 (class 1259 OID 33125)
-- Name: detail_reservasi; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.detail_reservasi (
    id_detail_reservasi integer NOT NULL,
    id_reservasi integer,
    id_kamar integer,
    harga_permalam numeric(12,2) NOT NULL,
    jumlah_malam integer NOT NULL,
    total_kamar numeric(14,2) GENERATED ALWAYS AS ((harga_permalam * (jumlah_malam)::numeric)) STORED,
    pajak numeric(14,2) DEFAULT 0 NOT NULL
);


ALTER TABLE public.detail_reservasi OWNER TO postgres;

--
-- TOC entry 235 (class 1259 OID 33124)
-- Name: detail_reservasi_id_detail_reservasi_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.detail_reservasi_id_detail_reservasi_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.detail_reservasi_id_detail_reservasi_seq OWNER TO postgres;

--
-- TOC entry 5378 (class 0 OID 0)
-- Dependencies: 235
-- Name: detail_reservasi_id_detail_reservasi_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.detail_reservasi_id_detail_reservasi_seq OWNED BY public.detail_reservasi.id_detail_reservasi;


--
-- TOC entry 238 (class 1259 OID 33145)
-- Name: detail_service; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.detail_service (
    id_detail_service integer NOT NULL,
    id_reservasi integer,
    id_service integer,
    jumlah integer DEFAULT 1 NOT NULL,
    subtotal numeric(12,2) NOT NULL
);


ALTER TABLE public.detail_service OWNER TO postgres;

--
-- TOC entry 237 (class 1259 OID 33144)
-- Name: detail_service_id_detail_service_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.detail_service_id_detail_service_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.detail_service_id_detail_service_seq OWNER TO postgres;

--
-- TOC entry 5379 (class 0 OID 0)
-- Dependencies: 237
-- Name: detail_service_id_detail_service_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.detail_service_id_detail_service_seq OWNED BY public.detail_service.id_detail_service;


--
-- TOC entry 243 (class 1259 OID 33227)
-- Name: favorit; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.favorit (
    id_favorit integer NOT NULL,
    id_pelanggan integer NOT NULL,
    id_tipe_kamar integer NOT NULL,
    tanggal_ditambahkan timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.favorit OWNER TO postgres;

--
-- TOC entry 242 (class 1259 OID 33226)
-- Name: favorit_id_favorit_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.favorit_id_favorit_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.favorit_id_favorit_seq OWNER TO postgres;

--
-- TOC entry 5380 (class 0 OID 0)
-- Dependencies: 242
-- Name: favorit_id_favorit_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.favorit_id_favorit_seq OWNED BY public.favorit.id_favorit;


--
-- TOC entry 234 (class 1259 OID 33110)
-- Name: invoice; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.invoice (
    id_invoice integer NOT NULL,
    id_reservasi integer,
    tanggal_invoice date,
    total_kamar numeric(12,0),
    total_service numeric(12,0),
    total_tagihan numeric(12,3),
    pajak numeric(14,2) DEFAULT 0 NOT NULL,
    biaya_service numeric(14,2) DEFAULT 0 NOT NULL
);


ALTER TABLE public.invoice OWNER TO postgres;

--
-- TOC entry 233 (class 1259 OID 33109)
-- Name: invoice_id_invoice_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.invoice_id_invoice_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.invoice_id_invoice_seq OWNER TO postgres;

--
-- TOC entry 5381 (class 0 OID 0)
-- Dependencies: 233
-- Name: invoice_id_invoice_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.invoice_id_invoice_seq OWNED BY public.invoice.id_invoice;


--
-- TOC entry 224 (class 1259 OID 33043)
-- Name: kamar; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.kamar (
    id_kamar integer NOT NULL,
    nomor_kamar character varying(10),
    id_tipe_kamar integer NOT NULL,
    status_kamar character varying(20) DEFAULT 'Tersedia'::character varying NOT NULL,
    lantai integer,
    CONSTRAINT kamar_status_check CHECK (((status_kamar)::text = ANY ((ARRAY['Tersedia'::character varying, 'Terisi'::character varying, 'Perawatan'::character varying])::text[])))
);


ALTER TABLE public.kamar OWNER TO postgres;

--
-- TOC entry 223 (class 1259 OID 33042)
-- Name: kamar_id_kamar_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.kamar_id_kamar_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.kamar_id_kamar_seq OWNER TO postgres;

--
-- TOC entry 5382 (class 0 OID 0)
-- Dependencies: 223
-- Name: kamar_id_kamar_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.kamar_id_kamar_seq OWNED BY public.kamar.id_kamar;


--
-- TOC entry 228 (class 1259 OID 33066)
-- Name: karyawan; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.karyawan (
    id_karyawan integer NOT NULL,
    nama character varying(100),
    jabatan character varying(50),
    email character varying(100),
    no_telepon character varying(20),
    tanggal_masuk date,
    password character varying(255)
);


ALTER TABLE public.karyawan OWNER TO postgres;

--
-- TOC entry 227 (class 1259 OID 33065)
-- Name: karyawan_id_karyawan_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.karyawan_id_karyawan_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.karyawan_id_karyawan_seq OWNER TO postgres;

--
-- TOC entry 5383 (class 0 OID 0)
-- Dependencies: 227
-- Name: karyawan_id_karyawan_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.karyawan_id_karyawan_seq OWNED BY public.karyawan.id_karyawan;


--
-- TOC entry 263 (class 1259 OID 33494)
-- Name: kerusakan_kamar; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.kerusakan_kamar (
    id_kerusakan integer NOT NULL,
    id_pemeriksaan bigint,
    id_kamar integer NOT NULL,
    id_reservasi integer,
    item character varying(80) NOT NULL,
    jenis character varying(10) DEFAULT 'Rusak'::character varying NOT NULL,
    deskripsi text,
    denda numeric(14,2) DEFAULT 0 NOT NULL,
    status_tagihan character varying(20) DEFAULT 'Belum Ditagih'::character varying NOT NULL,
    status_perbaikan character varying(25) DEFAULT 'Menunggu Perbaikan'::character varying NOT NULL,
    petugas character varying(100),
    waktu timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    CONSTRAINT kerusakan_kamar_denda_check CHECK ((denda >= (0)::numeric)),
    CONSTRAINT kerusakan_kamar_jenis_check CHECK (((jenis)::text = ANY ((ARRAY['Rusak'::character varying, 'Hilang'::character varying])::text[]))),
    CONSTRAINT kerusakan_kamar_status_perbaikan_check CHECK (((status_perbaikan)::text = ANY ((ARRAY['Menunggu Perbaikan'::character varying, 'Selesai'::character varying])::text[]))),
    CONSTRAINT kerusakan_kamar_status_tagihan_check CHECK (((status_tagihan)::text = ANY ((ARRAY['Belum Ditagih'::character varying, 'Ditagih'::character varying])::text[])))
);


ALTER TABLE public.kerusakan_kamar OWNER TO postgres;

--
-- TOC entry 262 (class 1259 OID 33493)
-- Name: kerusakan_kamar_id_kerusakan_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

ALTER TABLE public.kerusakan_kamar ALTER COLUMN id_kerusakan ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.kerusakan_kamar_id_kerusakan_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- TOC entry 220 (class 1259 OID 33023)
-- Name: layanan_service; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.layanan_service (
    id_service integer NOT NULL,
    nama_service character varying(100),
    harga_service numeric(12,3),
    deskripsi text,
    biaya_service numeric(12,2) DEFAULT 0 NOT NULL,
    CONSTRAINT layanan_service_biaya_service_check CHECK ((biaya_service >= (0)::numeric))
);


ALTER TABLE public.layanan_service OWNER TO postgres;

--
-- TOC entry 219 (class 1259 OID 33022)
-- Name: layanan_service_id_service_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.layanan_service_id_service_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.layanan_service_id_service_seq OWNER TO postgres;

--
-- TOC entry 5384 (class 0 OID 0)
-- Dependencies: 219
-- Name: layanan_service_id_service_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.layanan_service_id_service_seq OWNED BY public.layanan_service.id_service;


--
-- TOC entry 245 (class 1259 OID 33250)
-- Name: notifikasi; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.notifikasi (
    id_notifikasi integer NOT NULL,
    id_pelanggan integer NOT NULL,
    judul character varying(150) NOT NULL,
    pesan text NOT NULL,
    kategori character varying(30) DEFAULT 'umum'::character varying NOT NULL,
    status_dibaca boolean DEFAULT false NOT NULL,
    tanggal_notifikasi timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    tanggal_dibuat timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    tanggal_dibaca timestamp without time zone,
    id_transaksi integer
);


ALTER TABLE public.notifikasi OWNER TO postgres;

--
-- TOC entry 244 (class 1259 OID 33249)
-- Name: notifikasi_id_notifikasi_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.notifikasi_id_notifikasi_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.notifikasi_id_notifikasi_seq OWNER TO postgres;

--
-- TOC entry 5385 (class 0 OID 0)
-- Dependencies: 244
-- Name: notifikasi_id_notifikasi_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.notifikasi_id_notifikasi_seq OWNED BY public.notifikasi.id_notifikasi;


--
-- TOC entry 226 (class 1259 OID 33056)
-- Name: pelanggan; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pelanggan (
    id_pelanggan integer NOT NULL,
    nama_pelanggan character varying(100),
    email character varying(100),
    no_telepon character varying(20),
    alamat text,
    tanggal_daftar date DEFAULT CURRENT_TIMESTAMP,
    password character varying(255),
    foto_profil character varying(255)
);


ALTER TABLE public.pelanggan OWNER TO postgres;

--
-- TOC entry 225 (class 1259 OID 33055)
-- Name: pelanggan_id_pelanggan_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.pelanggan_id_pelanggan_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.pelanggan_id_pelanggan_seq OWNER TO postgres;

--
-- TOC entry 5386 (class 0 OID 0)
-- Dependencies: 225
-- Name: pelanggan_id_pelanggan_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.pelanggan_id_pelanggan_seq OWNED BY public.pelanggan.id_pelanggan;


--
-- TOC entry 268 (class 1259 OID 33634)
-- Name: pelayanan_layanan; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pelayanan_layanan (
    id_pelayanan bigint NOT NULL,
    sumber character varying(12) NOT NULL,
    id_sumber bigint NOT NULL,
    id_reservasi integer,
    status character varying(20) DEFAULT 'Menunggu'::character varying NOT NULL,
    catatan text,
    petugas character varying(100),
    mulai_pada timestamp without time zone,
    selesai_pada timestamp without time zone
);


ALTER TABLE public.pelayanan_layanan OWNER TO postgres;

--
-- TOC entry 267 (class 1259 OID 33633)
-- Name: pelayanan_layanan_id_pelayanan_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.pelayanan_layanan_id_pelayanan_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.pelayanan_layanan_id_pelayanan_seq OWNER TO postgres;

--
-- TOC entry 5387 (class 0 OID 0)
-- Dependencies: 267
-- Name: pelayanan_layanan_id_pelayanan_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.pelayanan_layanan_id_pelayanan_seq OWNED BY public.pelayanan_layanan.id_pelayanan;


--
-- TOC entry 249 (class 1259 OID 33316)
-- Name: pemakaian_layanan; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pemakaian_layanan (
    id_pemakaian bigint NOT NULL,
    id_reservasi integer NOT NULL,
    id_service integer,
    nama_service character varying(150) NOT NULL,
    harga_satuan numeric(14,2) DEFAULT 0 NOT NULL,
    jumlah integer DEFAULT 1 NOT NULL,
    catatan text,
    status_tagihan character varying(20) DEFAULT 'Belum Ditagih'::character varying NOT NULL,
    dicatat_oleh character varying(100),
    dicatat_pada timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    CONSTRAINT pemakaian_layanan_jumlah_check CHECK ((jumlah > 0))
);


ALTER TABLE public.pemakaian_layanan OWNER TO postgres;

--
-- TOC entry 248 (class 1259 OID 33315)
-- Name: pemakaian_layanan_id_pemakaian_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.pemakaian_layanan_id_pemakaian_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.pemakaian_layanan_id_pemakaian_seq OWNER TO postgres;

--
-- TOC entry 5388 (class 0 OID 0)
-- Dependencies: 248
-- Name: pemakaian_layanan_id_pemakaian_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.pemakaian_layanan_id_pemakaian_seq OWNED BY public.pemakaian_layanan.id_pemakaian;


--
-- TOC entry 272 (class 1259 OID 33667)
-- Name: pembersihan_kamar; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pembersihan_kamar (
    id_pembersihan bigint NOT NULL,
    id_kamar integer NOT NULL,
    id_reservasi integer,
    status character varying(20) DEFAULT 'Dikerjakan'::character varying NOT NULL,
    checklist text,
    status_akhir character varying(20),
    catatan text,
    petugas character varying(100),
    mulai_pada timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    selesai_pada timestamp without time zone
);


ALTER TABLE public.pembersihan_kamar OWNER TO postgres;

--
-- TOC entry 271 (class 1259 OID 33666)
-- Name: pembersihan_kamar_id_pembersihan_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.pembersihan_kamar_id_pembersihan_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.pembersihan_kamar_id_pembersihan_seq OWNER TO postgres;

--
-- TOC entry 5389 (class 0 OID 0)
-- Dependencies: 271
-- Name: pembersihan_kamar_id_pembersihan_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.pembersihan_kamar_id_pembersihan_seq OWNED BY public.pembersihan_kamar.id_pembersihan;


--
-- TOC entry 270 (class 1259 OID 33650)
-- Name: pemeriksaan_kamar; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pemeriksaan_kamar (
    id_pemeriksaan bigint NOT NULL,
    id_kamar integer NOT NULL,
    id_reservasi integer,
    hasil text NOT NULL,
    ada_kerusakan boolean DEFAULT false NOT NULL,
    catatan text,
    petugas character varying(100),
    waktu timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


ALTER TABLE public.pemeriksaan_kamar OWNER TO postgres;

--
-- TOC entry 269 (class 1259 OID 33649)
-- Name: pemeriksaan_kamar_id_pemeriksaan_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.pemeriksaan_kamar_id_pemeriksaan_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.pemeriksaan_kamar_id_pemeriksaan_seq OWNER TO postgres;

--
-- TOC entry 5390 (class 0 OID 0)
-- Dependencies: 269
-- Name: pemeriksaan_kamar_id_pemeriksaan_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.pemeriksaan_kamar_id_pemeriksaan_seq OWNED BY public.pemeriksaan_kamar.id_pemeriksaan;


--
-- TOC entry 247 (class 1259 OID 33284)
-- Name: pengajuan_reservasi; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pengajuan_reservasi (
    id_pengajuan integer NOT NULL,
    id_reservasi integer NOT NULL,
    id_pelanggan integer NOT NULL,
    jenis character varying(20) NOT NULL,
    checkin_baru date,
    checkout_baru date,
    catatan text,
    status character varying(20) DEFAULT 'Menunggu'::character varying NOT NULL,
    catatan_staf text,
    tanggal_pengajuan timestamp without time zone DEFAULT now() NOT NULL,
    tanggal_diproses timestamp without time zone,
    diproses_oleh integer,
    CONSTRAINT chk_jadwal_baru CHECK ((((jenis)::text = 'check_out'::text) OR ((checkin_baru IS NOT NULL) AND (checkout_baru IS NOT NULL) AND (checkout_baru > checkin_baru)))),
    CONSTRAINT pengajuan_reservasi_jenis_check CHECK (((jenis)::text = ANY ((ARRAY['ubah_jadwal'::character varying, 'check_out'::character varying])::text[]))),
    CONSTRAINT pengajuan_reservasi_status_check CHECK (((status)::text = ANY ((ARRAY['Menunggu'::character varying, 'Disetujui'::character varying, 'Ditolak'::character varying, 'Dibatalkan'::character varying])::text[])))
);


ALTER TABLE public.pengajuan_reservasi OWNER TO postgres;

--
-- TOC entry 246 (class 1259 OID 33283)
-- Name: pengajuan_reservasi_id_pengajuan_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.pengajuan_reservasi_id_pengajuan_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.pengajuan_reservasi_id_pengajuan_seq OWNER TO postgres;

--
-- TOC entry 5391 (class 0 OID 0)
-- Dependencies: 246
-- Name: pengajuan_reservasi_id_pengajuan_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.pengajuan_reservasi_id_pengajuan_seq OWNED BY public.pengajuan_reservasi.id_pengajuan;


--
-- TOC entry 241 (class 1259 OID 33186)
-- Name: pengaturan_hotel; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pengaturan_hotel (
    id_pengaturan integer DEFAULT 1 NOT NULL,
    nama_hotel character varying(100) DEFAULT 'Hotelku'::character varying NOT NULL,
    tagline character varying(200) DEFAULT 'Hotel & Resort'::character varying,
    alamat text,
    telepon character varying(20),
    email character varying(100),
    jam_checkin time without time zone DEFAULT '14:00:00'::time without time zone NOT NULL,
    jam_checkout time without time zone DEFAULT '12:00:00'::time without time zone NOT NULL,
    pajak_persen numeric(5,2) DEFAULT 0 NOT NULL,
    biaya_service_persen numeric(5,2) DEFAULT 0 NOT NULL,
    diperbarui_pada timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT satu_pengaturan_hotel CHECK ((id_pengaturan = 1)),
    CONSTRAINT validasi_pajak CHECK (((pajak_persen >= (0)::numeric) AND (pajak_persen <= (100)::numeric))),
    CONSTRAINT validasi_service CHECK (((biaya_service_persen >= (0)::numeric) AND (biaya_service_persen <= (100)::numeric)))
);


ALTER TABLE public.pengaturan_hotel OWNER TO postgres;

--
-- TOC entry 253 (class 1259 OID 33357)
-- Name: penolakan_checkin; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.penolakan_checkin (
    id_penolakan bigint NOT NULL,
    id_reservasi integer NOT NULL,
    alasan character varying(120) NOT NULL,
    catatan text,
    petugas character varying(100),
    waktu timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


ALTER TABLE public.penolakan_checkin OWNER TO postgres;

--
-- TOC entry 252 (class 1259 OID 33356)
-- Name: penolakan_checkin_id_penolakan_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.penolakan_checkin_id_penolakan_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.penolakan_checkin_id_penolakan_seq OWNER TO postgres;

--
-- TOC entry 5392 (class 0 OID 0)
-- Dependencies: 252
-- Name: penolakan_checkin_id_penolakan_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.penolakan_checkin_id_penolakan_seq OWNED BY public.penolakan_checkin.id_penolakan;


--
-- TOC entry 266 (class 1259 OID 33620)
-- Name: persiapan_kamar; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.persiapan_kamar (
    id_persiapan bigint NOT NULL,
    id_reservasi integer,
    id_kamar integer NOT NULL,
    checklist text,
    catatan text,
    petugas character varying(100),
    waktu timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


ALTER TABLE public.persiapan_kamar OWNER TO postgres;

--
-- TOC entry 265 (class 1259 OID 33619)
-- Name: persiapan_kamar_id_persiapan_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.persiapan_kamar_id_persiapan_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.persiapan_kamar_id_persiapan_seq OWNER TO postgres;

--
-- TOC entry 5393 (class 0 OID 0)
-- Dependencies: 265
-- Name: persiapan_kamar_id_persiapan_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.persiapan_kamar_id_persiapan_seq OWNED BY public.persiapan_kamar.id_persiapan;


--
-- TOC entry 273 (class 1259 OID 33681)
-- Name: profil_karyawan; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.profil_karyawan (
    id_karyawan integer NOT NULL,
    nama_panggilan character varying(60),
    bio character varying(200),
    shift_kerja character varying(20),
    aksen character varying(20) DEFAULT 'senja'::character varying NOT NULL,
    motif character varying(20) DEFAULT 'kawung'::character varying NOT NULL,
    avatar character varying(200),
    avatar_emblem character varying(20) DEFAULT 'garuda'::character varying NOT NULL,
    tema character varying(10) DEFAULT 'terang'::character varying NOT NULL,
    diperbarui timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


ALTER TABLE public.profil_karyawan OWNER TO postgres;

--
-- TOC entry 230 (class 1259 OID 33074)
-- Name: reservasi; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.reservasi (
    id_reservasi integer NOT NULL,
    id_pelanggan integer,
    id_karyawan integer,
    tanggal_checkin date,
    tanggal_checkout date,
    lama_menginap integer,
    status_reservasi character varying(20) DEFAULT 'Menunggu Konfirmasi'::character varying NOT NULL,
    id_tipe_kamar integer,
    CONSTRAINT reservasi_status_check CHECK (((status_reservasi)::text = ANY ((ARRAY['Menunggu Konfirmasi'::character varying, 'Dikonfirmasi'::character varying, 'Check-in'::character varying, 'Selesai'::character varying, 'Dibatalkan'::character varying, 'Ditolak'::character varying])::text[])))
);


ALTER TABLE public.reservasi OWNER TO postgres;

--
-- TOC entry 229 (class 1259 OID 33073)
-- Name: reservasi_id_reservasi_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.reservasi_id_reservasi_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.reservasi_id_reservasi_seq OWNER TO postgres;

--
-- TOC entry 5394 (class 0 OID 0)
-- Dependencies: 229
-- Name: reservasi_id_reservasi_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.reservasi_id_reservasi_seq OWNED BY public.reservasi.id_reservasi;


--
-- TOC entry 257 (class 1259 OID 33400)
-- Name: tamu_reservasi; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.tamu_reservasi (
    id_tamu integer NOT NULL,
    id_reservasi integer NOT NULL,
    nama_tamu character varying(100) NOT NULL,
    jenis_identitas character varying(20),
    no_identitas character varying(40),
    no_telepon character varying(25),
    email character varying(100),
    permintaan_khusus character varying(300),
    tamu_utama boolean DEFAULT false NOT NULL
);


ALTER TABLE public.tamu_reservasi OWNER TO postgres;

--
-- TOC entry 256 (class 1259 OID 33399)
-- Name: tamu_reservasi_id_tamu_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.tamu_reservasi_id_tamu_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.tamu_reservasi_id_tamu_seq OWNER TO postgres;

--
-- TOC entry 5395 (class 0 OID 0)
-- Dependencies: 256
-- Name: tamu_reservasi_id_tamu_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.tamu_reservasi_id_tamu_seq OWNED BY public.tamu_reservasi.id_tamu;


--
-- TOC entry 222 (class 1259 OID 33033)
-- Name: tipe_kamar; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.tipe_kamar (
    id_tipe_kamar integer NOT NULL,
    nama_tipe character varying(50),
    kapasitas integer,
    harga_permalam numeric(12,3),
    deskripsi text
);


ALTER TABLE public.tipe_kamar OWNER TO postgres;

--
-- TOC entry 221 (class 1259 OID 33032)
-- Name: tipe_kamar_id_tipe_kamar_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.tipe_kamar_id_tipe_kamar_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.tipe_kamar_id_tipe_kamar_seq OWNER TO postgres;

--
-- TOC entry 5396 (class 0 OID 0)
-- Dependencies: 221
-- Name: tipe_kamar_id_tipe_kamar_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.tipe_kamar_id_tipe_kamar_seq OWNED BY public.tipe_kamar.id_tipe_kamar;


--
-- TOC entry 232 (class 1259 OID 33097)
-- Name: transaksi; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.transaksi (
    id_transaksi integer NOT NULL,
    id_reservasi integer,
    tanggal_reservasi date,
    metode_pembayaran character varying(30),
    total_bayar numeric(12,3),
    status_pembayaran character varying(20) DEFAULT 'Menunggu Verifikasi'::character varying NOT NULL,
    bukti_pembayaran character varying(255),
    waktu_pembayaran timestamp without time zone,
    catatan_verifikasi text,
    pajak numeric(14,2) DEFAULT 0 NOT NULL,
    biaya_service numeric(14,2) DEFAULT 0 NOT NULL,
    diverifikasi_oleh integer,
    waktu_verifikasi timestamp without time zone,
    CONSTRAINT transaksi_status_check CHECK (((status_pembayaran)::text = ANY ((ARRAY['Menunggu Verifikasi'::character varying, 'Terverifikasi'::character varying, 'Ditolak'::character varying])::text[])))
);


ALTER TABLE public.transaksi OWNER TO postgres;

--
-- TOC entry 231 (class 1259 OID 33096)
-- Name: transaksi_id_transaksi_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.transaksi_id_transaksi_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.transaksi_id_transaksi_seq OWNER TO postgres;

--
-- TOC entry 5397 (class 0 OID 0)
-- Dependencies: 231
-- Name: transaksi_id_transaksi_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.transaksi_id_transaksi_seq OWNED BY public.transaksi.id_transaksi;


--
-- TOC entry 264 (class 1259 OID 33612)
-- Name: v_laporan_keuangan; Type: VIEW; Schema: public; Owner: postgres
--

CREATE VIEW public.v_laporan_keuangan AS
 SELECT t.id_transaksi,
    t.id_reservasi,
    p.nama_pelanggan,
    t.tanggal_reservasi,
    t.waktu_pembayaran,
    t.metode_pembayaran,
    t.status_pembayaran,
    t.total_bayar,
    t.pajak,
    t.biaya_service
   FROM ((public.transaksi t
     JOIN public.reservasi r ON ((r.id_reservasi = t.id_reservasi)))
     LEFT JOIN public.pelanggan p ON ((p.id_pelanggan = r.id_pelanggan)));


ALTER VIEW public.v_laporan_keuangan OWNER TO postgres;

--
-- TOC entry 5064 (class 2604 OID 33425)
-- Name: biaya_tambahan id_biaya; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.biaya_tambahan ALTER COLUMN id_biaya SET DEFAULT nextval('public.biaya_tambahan_id_biaya_seq'::regclass);


--
-- TOC entry 5044 (class 2604 OID 33341)
-- Name: checkin_log id_checkin; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.checkin_log ALTER COLUMN id_checkin SET DEFAULT nextval('public.checkin_log_id_checkin_seq'::regclass);


--
-- TOC entry 5050 (class 2604 OID 33374)
-- Name: checkout_log id_checkout; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.checkout_log ALTER COLUMN id_checkout SET DEFAULT nextval('public.checkout_log_id_checkout_seq'::regclass);


--
-- TOC entry 5018 (class 2604 OID 33169)
-- Name: detail_invoice id_detail_invoice; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_invoice ALTER COLUMN id_detail_invoice SET DEFAULT nextval('public.detail_invoice_id_detail_invoice_seq'::regclass);


--
-- TOC entry 5013 (class 2604 OID 33128)
-- Name: detail_reservasi id_detail_reservasi; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_reservasi ALTER COLUMN id_detail_reservasi SET DEFAULT nextval('public.detail_reservasi_id_detail_reservasi_seq'::regclass);


--
-- TOC entry 5016 (class 2604 OID 33148)
-- Name: detail_service id_detail_service; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_service ALTER COLUMN id_detail_service SET DEFAULT nextval('public.detail_service_id_detail_service_seq'::regclass);


--
-- TOC entry 5028 (class 2604 OID 33230)
-- Name: favorit id_favorit; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.favorit ALTER COLUMN id_favorit SET DEFAULT nextval('public.favorit_id_favorit_seq'::regclass);


--
-- TOC entry 5008 (class 2604 OID 33113)
-- Name: invoice id_invoice; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.invoice ALTER COLUMN id_invoice SET DEFAULT nextval('public.invoice_id_invoice_seq'::regclass);


--
-- TOC entry 4998 (class 2604 OID 33046)
-- Name: kamar id_kamar; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.kamar ALTER COLUMN id_kamar SET DEFAULT nextval('public.kamar_id_kamar_seq'::regclass);


--
-- TOC entry 5002 (class 2604 OID 33069)
-- Name: karyawan id_karyawan; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.karyawan ALTER COLUMN id_karyawan SET DEFAULT nextval('public.karyawan_id_karyawan_seq'::regclass);


--
-- TOC entry 4993 (class 2604 OID 33026)
-- Name: layanan_service id_service; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.layanan_service ALTER COLUMN id_service SET DEFAULT nextval('public.layanan_service_id_service_seq'::regclass);


--
-- TOC entry 5030 (class 2604 OID 33253)
-- Name: notifikasi id_notifikasi; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.notifikasi ALTER COLUMN id_notifikasi SET DEFAULT nextval('public.notifikasi_id_notifikasi_seq'::regclass);


--
-- TOC entry 4999 (class 2604 OID 33059)
-- Name: pelanggan id_pelanggan; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pelanggan ALTER COLUMN id_pelanggan SET DEFAULT nextval('public.pelanggan_id_pelanggan_seq'::regclass);


--
-- TOC entry 5074 (class 2604 OID 33637)
-- Name: pelayanan_layanan id_pelayanan; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pelayanan_layanan ALTER COLUMN id_pelayanan SET DEFAULT nextval('public.pelayanan_layanan_id_pelayanan_seq'::regclass);


--
-- TOC entry 5038 (class 2604 OID 33319)
-- Name: pemakaian_layanan id_pemakaian; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pemakaian_layanan ALTER COLUMN id_pemakaian SET DEFAULT nextval('public.pemakaian_layanan_id_pemakaian_seq'::regclass);


--
-- TOC entry 5079 (class 2604 OID 33670)
-- Name: pembersihan_kamar id_pembersihan; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pembersihan_kamar ALTER COLUMN id_pembersihan SET DEFAULT nextval('public.pembersihan_kamar_id_pembersihan_seq'::regclass);


--
-- TOC entry 5076 (class 2604 OID 33653)
-- Name: pemeriksaan_kamar id_pemeriksaan; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pemeriksaan_kamar ALTER COLUMN id_pemeriksaan SET DEFAULT nextval('public.pemeriksaan_kamar_id_pemeriksaan_seq'::regclass);


--
-- TOC entry 5035 (class 2604 OID 33287)
-- Name: pengajuan_reservasi id_pengajuan; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pengajuan_reservasi ALTER COLUMN id_pengajuan SET DEFAULT nextval('public.pengajuan_reservasi_id_pengajuan_seq'::regclass);


--
-- TOC entry 5048 (class 2604 OID 33360)
-- Name: penolakan_checkin id_penolakan; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.penolakan_checkin ALTER COLUMN id_penolakan SET DEFAULT nextval('public.penolakan_checkin_id_penolakan_seq'::regclass);


--
-- TOC entry 5072 (class 2604 OID 33623)
-- Name: persiapan_kamar id_persiapan; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.persiapan_kamar ALTER COLUMN id_persiapan SET DEFAULT nextval('public.persiapan_kamar_id_persiapan_seq'::regclass);


--
-- TOC entry 5004 (class 2604 OID 33077)
-- Name: reservasi id_reservasi; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.reservasi ALTER COLUMN id_reservasi SET DEFAULT nextval('public.reservasi_id_reservasi_seq'::regclass);


--
-- TOC entry 5061 (class 2604 OID 33403)
-- Name: tamu_reservasi id_tamu; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tamu_reservasi ALTER COLUMN id_tamu SET DEFAULT nextval('public.tamu_reservasi_id_tamu_seq'::regclass);


--
-- TOC entry 4996 (class 2604 OID 33036)
-- Name: tipe_kamar id_tipe_kamar; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tipe_kamar ALTER COLUMN id_tipe_kamar SET DEFAULT nextval('public.tipe_kamar_id_tipe_kamar_seq'::regclass);


--
-- TOC entry 5005 (class 2604 OID 33100)
-- Name: transaksi id_transaksi; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.transaksi ALTER COLUMN id_transaksi SET DEFAULT nextval('public.transaksi_id_transaksi_seq'::regclass);


--
-- TOC entry 5162 (class 2606 OID 33441)
-- Name: biaya_tambahan biaya_tambahan_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.biaya_tambahan
    ADD CONSTRAINT biaya_tambahan_pkey PRIMARY KEY (id_biaya);


--
-- TOC entry 5153 (class 2606 OID 33355)
-- Name: checkin_log checkin_log_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.checkin_log
    ADD CONSTRAINT checkin_log_pkey PRIMARY KEY (id_checkin);


--
-- TOC entry 5157 (class 2606 OID 33398)
-- Name: checkout_log checkout_log_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.checkout_log
    ADD CONSTRAINT checkout_log_pkey PRIMARY KEY (id_checkout);


--
-- TOC entry 5133 (class 2606 OID 33176)
-- Name: detail_invoice detail_invoice_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_invoice
    ADD CONSTRAINT detail_invoice_pkey PRIMARY KEY (id_detail_invoice);


--
-- TOC entry 5126 (class 2606 OID 33133)
-- Name: detail_reservasi detail_reservasi_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_reservasi
    ADD CONSTRAINT detail_reservasi_pkey PRIMARY KEY (id_detail_reservasi);


--
-- TOC entry 5130 (class 2606 OID 33154)
-- Name: detail_service detail_service_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_service
    ADD CONSTRAINT detail_service_pkey PRIMARY KEY (id_detail_service);


--
-- TOC entry 5138 (class 2606 OID 33236)
-- Name: favorit favorit_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.favorit
    ADD CONSTRAINT favorit_pkey PRIMARY KEY (id_favorit);


--
-- TOC entry 5124 (class 2606 OID 33116)
-- Name: invoice invoice_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.invoice
    ADD CONSTRAINT invoice_pkey PRIMARY KEY (id_invoice);


--
-- TOC entry 5109 (class 2606 OID 33049)
-- Name: kamar kamar_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.kamar
    ADD CONSTRAINT kamar_pkey PRIMARY KEY (id_kamar);


--
-- TOC entry 5113 (class 2606 OID 33072)
-- Name: karyawan karyawan_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.karyawan
    ADD CONSTRAINT karyawan_pkey PRIMARY KEY (id_karyawan);


--
-- TOC entry 5171 (class 2606 OID 33512)
-- Name: kerusakan_kamar kerusakan_kamar_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.kerusakan_kamar
    ADD CONSTRAINT kerusakan_kamar_pkey PRIMARY KEY (id_kerusakan);


--
-- TOC entry 5104 (class 2606 OID 33031)
-- Name: layanan_service layanan_service_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.layanan_service
    ADD CONSTRAINT layanan_service_pkey PRIMARY KEY (id_service);


--
-- TOC entry 5144 (class 2606 OID 33267)
-- Name: notifikasi notifikasi_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.notifikasi
    ADD CONSTRAINT notifikasi_pkey PRIMARY KEY (id_notifikasi);


--
-- TOC entry 5111 (class 2606 OID 33064)
-- Name: pelanggan pelanggan_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pelanggan
    ADD CONSTRAINT pelanggan_pkey PRIMARY KEY (id_pelanggan);


--
-- TOC entry 5176 (class 2606 OID 33646)
-- Name: pelayanan_layanan pelayanan_layanan_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pelayanan_layanan
    ADD CONSTRAINT pelayanan_layanan_pkey PRIMARY KEY (id_pelayanan);


--
-- TOC entry 5178 (class 2606 OID 33648)
-- Name: pelayanan_layanan pelayanan_layanan_sumber_id_sumber_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pelayanan_layanan
    ADD CONSTRAINT pelayanan_layanan_sumber_id_sumber_key UNIQUE (sumber, id_sumber);


--
-- TOC entry 5151 (class 2606 OID 33335)
-- Name: pemakaian_layanan pemakaian_layanan_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pemakaian_layanan
    ADD CONSTRAINT pemakaian_layanan_pkey PRIMARY KEY (id_pemakaian);


--
-- TOC entry 5182 (class 2606 OID 33680)
-- Name: pembersihan_kamar pembersihan_kamar_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pembersihan_kamar
    ADD CONSTRAINT pembersihan_kamar_pkey PRIMARY KEY (id_pembersihan);


--
-- TOC entry 5180 (class 2606 OID 33664)
-- Name: pemeriksaan_kamar pemeriksaan_kamar_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pemeriksaan_kamar
    ADD CONSTRAINT pemeriksaan_kamar_pkey PRIMARY KEY (id_pemeriksaan);


--
-- TOC entry 5148 (class 2606 OID 33302)
-- Name: pengajuan_reservasi pengajuan_reservasi_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pengajuan_reservasi
    ADD CONSTRAINT pengajuan_reservasi_pkey PRIMARY KEY (id_pengajuan);


--
-- TOC entry 5136 (class 2606 OID 33209)
-- Name: pengaturan_hotel pengaturan_hotel_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pengaturan_hotel
    ADD CONSTRAINT pengaturan_hotel_pkey PRIMARY KEY (id_pengaturan);


--
-- TOC entry 5155 (class 2606 OID 33369)
-- Name: penolakan_checkin penolakan_checkin_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.penolakan_checkin
    ADD CONSTRAINT penolakan_checkin_pkey PRIMARY KEY (id_penolakan);


--
-- TOC entry 5174 (class 2606 OID 33631)
-- Name: persiapan_kamar persiapan_kamar_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.persiapan_kamar
    ADD CONSTRAINT persiapan_kamar_pkey PRIMARY KEY (id_persiapan);


--
-- TOC entry 5184 (class 2606 OID 33698)
-- Name: profil_karyawan profil_karyawan_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.profil_karyawan
    ADD CONSTRAINT profil_karyawan_pkey PRIMARY KEY (id_karyawan);


--
-- TOC entry 5117 (class 2606 OID 33080)
-- Name: reservasi reservasi_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.reservasi
    ADD CONSTRAINT reservasi_pkey PRIMARY KEY (id_reservasi);


--
-- TOC entry 5160 (class 2606 OID 33414)
-- Name: tamu_reservasi tamu_reservasi_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tamu_reservasi
    ADD CONSTRAINT tamu_reservasi_pkey PRIMARY KEY (id_tamu);


--
-- TOC entry 5106 (class 2606 OID 33041)
-- Name: tipe_kamar tipe_kamar_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tipe_kamar
    ADD CONSTRAINT tipe_kamar_pkey PRIMARY KEY (id_tipe_kamar);


--
-- TOC entry 5121 (class 2606 OID 33103)
-- Name: transaksi transaksi_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.transaksi
    ADD CONSTRAINT transaksi_pkey PRIMARY KEY (id_transaksi);


--
-- TOC entry 5140 (class 2606 OID 33238)
-- Name: favorit unik_favorit_pelanggan_kamar; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.favorit
    ADD CONSTRAINT unik_favorit_pelanggan_kamar UNIQUE (id_pelanggan, id_tipe_kamar);


--
-- TOC entry 5163 (class 1259 OID 33447)
-- Name: idx_biaya_tambahan_reservasi; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_biaya_tambahan_reservasi ON public.biaya_tambahan USING btree (id_reservasi);


--
-- TOC entry 5134 (class 1259 OID 33608)
-- Name: idx_detail_invoice_invoice; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_detail_invoice_invoice ON public.detail_invoice USING btree (id_invoice);


--
-- TOC entry 5127 (class 1259 OID 33603)
-- Name: idx_detail_reservasi_kamar; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_detail_reservasi_kamar ON public.detail_reservasi USING btree (id_kamar);


--
-- TOC entry 5128 (class 1259 OID 33602)
-- Name: idx_detail_reservasi_reservasi; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_detail_reservasi_reservasi ON public.detail_reservasi USING btree (id_reservasi);


--
-- TOC entry 5131 (class 1259 OID 33604)
-- Name: idx_detail_service_reservasi; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_detail_service_reservasi ON public.detail_service USING btree (id_reservasi);


--
-- TOC entry 5122 (class 1259 OID 33607)
-- Name: idx_invoice_reservasi; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_invoice_reservasi ON public.invoice USING btree (id_reservasi);


--
-- TOC entry 5107 (class 1259 OID 33609)
-- Name: idx_kamar_tipe; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_kamar_tipe ON public.kamar USING btree (id_tipe_kamar);


--
-- TOC entry 5168 (class 1259 OID 33665)
-- Name: idx_kerusakan_kamar_res; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_kerusakan_kamar_res ON public.kerusakan_kamar USING btree (id_reservasi);


--
-- TOC entry 5142 (class 1259 OID 33273)
-- Name: idx_notifikasi_pelanggan; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_notifikasi_pelanggan ON public.notifikasi USING btree (id_pelanggan, tanggal_notifikasi DESC);


--
-- TOC entry 5149 (class 1259 OID 33336)
-- Name: idx_pemakaian_layanan_reservasi; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_pemakaian_layanan_reservasi ON public.pemakaian_layanan USING btree (id_reservasi);


--
-- TOC entry 5145 (class 1259 OID 33313)
-- Name: idx_pengajuan_pelanggan; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_pengajuan_pelanggan ON public.pengajuan_reservasi USING btree (id_pelanggan, id_pengajuan DESC);


--
-- TOC entry 5146 (class 1259 OID 33314)
-- Name: idx_pengajuan_reservasi; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_pengajuan_reservasi ON public.pengajuan_reservasi USING btree (id_reservasi, status);


--
-- TOC entry 5172 (class 1259 OID 33632)
-- Name: idx_persiapan_kamar_res; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_persiapan_kamar_res ON public.persiapan_kamar USING btree (id_reservasi, id_kamar);


--
-- TOC entry 5114 (class 1259 OID 33600)
-- Name: idx_reservasi_pelanggan; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_reservasi_pelanggan ON public.reservasi USING btree (id_pelanggan);


--
-- TOC entry 5115 (class 1259 OID 33601)
-- Name: idx_reservasi_status_tanggal; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_reservasi_status_tanggal ON public.reservasi USING btree (status_reservasi, tanggal_checkin, tanggal_checkout);


--
-- TOC entry 5158 (class 1259 OID 33420)
-- Name: idx_tamu_reservasi_reservasi; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_tamu_reservasi_reservasi ON public.tamu_reservasi USING btree (id_reservasi);


--
-- TOC entry 5118 (class 1259 OID 33605)
-- Name: idx_transaksi_reservasi; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_transaksi_reservasi ON public.transaksi USING btree (id_reservasi);


--
-- TOC entry 5119 (class 1259 OID 33606)
-- Name: idx_transaksi_status; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_transaksi_status ON public.transaksi USING btree (status_pembayaran, waktu_pembayaran);


--
-- TOC entry 5164 (class 1259 OID 33448)
-- Name: uq_biaya_keterlambatan; Type: INDEX; Schema: public; Owner: postgres
--

CREATE UNIQUE INDEX uq_biaya_keterlambatan ON public.biaya_tambahan USING btree (id_reservasi) WHERE ((jenis)::text = 'Keterlambatan Check-out'::text);


--
-- TOC entry 5211 (class 2606 OID 33555)
-- Name: biaya_tambahan biaya_tambahan_diverifikasi_oleh_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.biaya_tambahan
    ADD CONSTRAINT biaya_tambahan_diverifikasi_oleh_fkey FOREIGN KEY (diverifikasi_oleh) REFERENCES public.karyawan(id_karyawan) ON DELETE SET NULL;


--
-- TOC entry 5212 (class 2606 OID 33442)
-- Name: biaya_tambahan biaya_tambahan_id_reservasi_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.biaya_tambahan
    ADD CONSTRAINT biaya_tambahan_id_reservasi_fkey FOREIGN KEY (id_reservasi) REFERENCES public.reservasi(id_reservasi) ON DELETE CASCADE;


--
-- TOC entry 5196 (class 2606 OID 33177)
-- Name: detail_invoice detail_invoice_id_invoice_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_invoice
    ADD CONSTRAINT detail_invoice_id_invoice_fkey FOREIGN KEY (id_invoice) REFERENCES public.invoice(id_invoice);


--
-- TOC entry 5192 (class 2606 OID 33139)
-- Name: detail_reservasi detail_reservasi_id_kamar_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_reservasi
    ADD CONSTRAINT detail_reservasi_id_kamar_fkey FOREIGN KEY (id_kamar) REFERENCES public.kamar(id_kamar);


--
-- TOC entry 5193 (class 2606 OID 33134)
-- Name: detail_reservasi detail_reservasi_id_reservasi_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_reservasi
    ADD CONSTRAINT detail_reservasi_id_reservasi_fkey FOREIGN KEY (id_reservasi) REFERENCES public.reservasi(id_reservasi);


--
-- TOC entry 5194 (class 2606 OID 33155)
-- Name: detail_service detail_service_id_reservasi_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_service
    ADD CONSTRAINT detail_service_id_reservasi_fkey FOREIGN KEY (id_reservasi) REFERENCES public.reservasi(id_reservasi);


--
-- TOC entry 5195 (class 2606 OID 33160)
-- Name: detail_service detail_service_id_service_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_service
    ADD CONSTRAINT detail_service_id_service_fkey FOREIGN KEY (id_service) REFERENCES public.layanan_service(id_service);


--
-- TOC entry 5197 (class 2606 OID 33239)
-- Name: favorit fk_favorit_pelanggan; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.favorit
    ADD CONSTRAINT fk_favorit_pelanggan FOREIGN KEY (id_pelanggan) REFERENCES public.pelanggan(id_pelanggan) ON DELETE CASCADE;


--
-- TOC entry 5198 (class 2606 OID 33244)
-- Name: favorit fk_favorit_tipe_kamar; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.favorit
    ADD CONSTRAINT fk_favorit_tipe_kamar FOREIGN KEY (id_tipe_kamar) REFERENCES public.tipe_kamar(id_tipe_kamar) ON DELETE CASCADE;


--
-- TOC entry 5199 (class 2606 OID 33268)
-- Name: notifikasi fk_notifikasi_pelanggan; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.notifikasi
    ADD CONSTRAINT fk_notifikasi_pelanggan FOREIGN KEY (id_pelanggan) REFERENCES public.pelanggan(id_pelanggan) ON DELETE CASCADE;


--
-- TOC entry 5191 (class 2606 OID 33117)
-- Name: invoice invoice_id_reservasi_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.invoice
    ADD CONSTRAINT invoice_id_reservasi_fkey FOREIGN KEY (id_reservasi) REFERENCES public.reservasi(id_reservasi);


--
-- TOC entry 5185 (class 2606 OID 33050)
-- Name: kamar kamar_id_tipe_kamar_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.kamar
    ADD CONSTRAINT kamar_id_tipe_kamar_fkey FOREIGN KEY (id_tipe_kamar) REFERENCES public.tipe_kamar(id_tipe_kamar);


--
-- TOC entry 5217 (class 2606 OID 33518)
-- Name: kerusakan_kamar kerusakan_kamar_id_kamar_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.kerusakan_kamar
    ADD CONSTRAINT kerusakan_kamar_id_kamar_fkey FOREIGN KEY (id_kamar) REFERENCES public.kamar(id_kamar);


--
-- TOC entry 5219 (class 2606 OID 33513)
-- Name: kerusakan_kamar kerusakan_kamar_id_reservasi_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.kerusakan_kamar
    ADD CONSTRAINT kerusakan_kamar_id_reservasi_fkey FOREIGN KEY (id_reservasi) REFERENCES public.reservasi(id_reservasi) ON DELETE CASCADE;


--
-- TOC entry 5201 (class 2606 OID 33278)
-- Name: notifikasi notifikasi_id_transaksi_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.notifikasi
    ADD CONSTRAINT notifikasi_id_transaksi_fkey FOREIGN KEY (id_transaksi) REFERENCES public.transaksi(id_transaksi) ON DELETE CASCADE;


--
-- TOC entry 5202 (class 2606 OID 33560)
-- Name: pengajuan_reservasi pengajuan_reservasi_diproses_oleh_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pengajuan_reservasi
    ADD CONSTRAINT pengajuan_reservasi_diproses_oleh_fkey FOREIGN KEY (diproses_oleh) REFERENCES public.karyawan(id_karyawan) ON DELETE SET NULL;


--
-- TOC entry 5203 (class 2606 OID 33308)
-- Name: pengajuan_reservasi pengajuan_reservasi_id_pelanggan_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pengajuan_reservasi
    ADD CONSTRAINT pengajuan_reservasi_id_pelanggan_fkey FOREIGN KEY (id_pelanggan) REFERENCES public.pelanggan(id_pelanggan) ON DELETE CASCADE;


--
-- TOC entry 5204 (class 2606 OID 33303)
-- Name: pengajuan_reservasi pengajuan_reservasi_id_reservasi_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pengajuan_reservasi
    ADD CONSTRAINT pengajuan_reservasi_id_reservasi_fkey FOREIGN KEY (id_reservasi) REFERENCES public.reservasi(id_reservasi) ON DELETE CASCADE;


--
-- TOC entry 5186 (class 2606 OID 33086)
-- Name: reservasi reservasi_id_karyawan_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.reservasi
    ADD CONSTRAINT reservasi_id_karyawan_fkey FOREIGN KEY (id_karyawan) REFERENCES public.karyawan(id_karyawan);


--
-- TOC entry 5187 (class 2606 OID 33081)
-- Name: reservasi reservasi_id_pelanggan_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.reservasi
    ADD CONSTRAINT reservasi_id_pelanggan_fkey FOREIGN KEY (id_pelanggan) REFERENCES public.pelanggan(id_pelanggan);


--
-- TOC entry 5188 (class 2606 OID 33091)
-- Name: reservasi reservasi_id_tipe_kamar_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.reservasi
    ADD CONSTRAINT reservasi_id_tipe_kamar_fkey FOREIGN KEY (id_tipe_kamar) REFERENCES public.tipe_kamar(id_tipe_kamar);


--
-- TOC entry 5210 (class 2606 OID 33415)
-- Name: tamu_reservasi tamu_reservasi_id_reservasi_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tamu_reservasi
    ADD CONSTRAINT tamu_reservasi_id_reservasi_fkey FOREIGN KEY (id_reservasi) REFERENCES public.reservasi(id_reservasi) ON DELETE CASCADE;


--
-- TOC entry 5189 (class 2606 OID 33550)
-- Name: transaksi transaksi_diverifikasi_oleh_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.transaksi
    ADD CONSTRAINT transaksi_diverifikasi_oleh_fkey FOREIGN KEY (diverifikasi_oleh) REFERENCES public.karyawan(id_karyawan) ON DELETE SET NULL;


--
-- TOC entry 5190 (class 2606 OID 33104)
-- Name: transaksi transaksi_id_reservasi_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.transaksi
    ADD CONSTRAINT transaksi_id_reservasi_fkey FOREIGN KEY (id_reservasi) REFERENCES public.reservasi(id_reservasi);


-- Completed on 2026-11-25 14:40:51

--
-- PostgreSQL database dump complete
--

\unrestrict TT5HPdiwrftEJ2EzUIiCKjWKKyh3TOxnnBLGzHgCGMX6yQrubh8SrgQKg2uzhOZ

