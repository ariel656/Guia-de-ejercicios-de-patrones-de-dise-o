<?php

// ==========================================
// PATRONES DE DISEÑO EN PHP - TODOS JUNTOS
// ==========================================

echo "========================================\n";
echo "EJERCICIO 1: FACTORY\n";
echo "========================================\n";

// === EJERCICIO 1 - PATRÓN FACTORY ===

interface Personaje {
    public function atacar();
    public function velocidad();
}

class Esqueleto implements Personaje {
    public function atacar() {
        echo "Esqueleto ataca con flechas.\n";
    }

    public function velocidad() {
        echo "Velocidad del Esqueleto: 10\n";
    }
}

class Zombi implements Personaje {
    public function atacar() {
        echo "Zombi ataca con mordiscos.\n";
    }

    public function velocidad() {
        echo "Velocidad del Zombi: 5\n";
    }
}

class PersonajeFactory {
    public static function crearPersonaje(string $nivel): Personaje {
        return match($nivel) {
            'facil' => new Esqueleto(),
            'dificil' => new Zombi(),
            default => throw new Exception("Nivel no válido: $nivel")
        };
    }
}

// Uso:
$personaje1 = PersonajeFactory::crearPersonaje("facil");
$personaje1->atacar();
$personaje1->velocidad();

$personaje2 = PersonajeFactory::crearPersonaje("dificil");
$personaje2->atacar();
$personaje2->velocidad();

echo "\n";


// =========================================
echo "========================================\n";
echo "EJERCICIO 2: ADAPTER\n";
echo "========================================\n";

// === EJERCICIO 2 - PATRÓN ADAPTER ===

interface ArchivoCompatible {
    public function abrirArchivo();
}

class ArchivoWin7 {
    private string $tipo;

    public function __construct(string $tipo) {
        $this->tipo = $tipo;
    }

    public function abrirAntiguo() {
        echo "Abriendo archivo '$this->tipo' en formato antiguo de Windows 7.\n";
    }
}

class AdaptadorArchivo implements ArchivoCompatible {
    private ArchivoWin7 $archivoWin7;

    public function __construct(ArchivoWin7 $archivo) {
        $this->archivoWin7 = $archivo;
    }

    public function abrirArchivo() {
        $this->archivoWin7->abrirAntiguo();
    }
}

// Uso:
$archivoWord = new ArchivoWin7("Word");
$archivoAdaptado = new AdaptadorArchivo($archivoWord);
$archivoAdaptado->abrirArchivo();

echo "\n";


// =========================================
echo "========================================\n";
echo "EJERCICIO 3: DECORATOR\n";
echo "========================================\n";

// === EJERCICIO 3 - PATRÓN DECORATOR ===

interface PersonajeJuego {
    public function getDescripcion(): string;
    public function getPoder(): int;
}

class Guerrero implements PersonajeJuego {
    public function getDescripcion(): string {
        return "Guerrero";
    }

    public function getPoder(): int {
        return 10;
    }
}

class Mago implements PersonajeJuego {
    public function getDescripcion(): string {
        return "Mago";
    }

    public function getPoder(): int {
        return 8;
    }
}

abstract class ArmaDecorator implements PersonajeJuego {
    protected PersonajeJuego $personaje;

    public function __construct(PersonajeJuego $personaje) {
        $this->personaje = $personaje;
    }
}

class Espada extends ArmaDecorator {
    public function getDescripcion(): string {
        return $this->personaje->getDescripcion() . " con Espada";
    }

    public function getPoder(): int {
        return $this->personaje->getPoder() + 5;
    }
}

class Varita extends ArmaDecorator {
    public function getDescripcion(): string {
        return $this->personaje->getDescripcion() . " con Varita Mágica";
    }

    public function getPoder(): int {
        return $this->personaje->getPoder() + 7;
    }
}

// Uso:
$guerrero = new Guerrero();
$guerreroConEspada = new Espada($guerrero);

$mago = new Mago();
$magoConVarita = new Varita($mago);

echo $guerreroConEspada->getDescripcion() . " - Poder: " . $guerreroConEspada->getPoder() . "\n";
echo $magoConVarita->getDescripcion() . " - Poder: " . $magoConVarita->getPoder() . "\n";

echo "\n";


// =========================================
echo "========================================\n";
echo "EJERCICIO 4: STRATEGY\n";
echo "========================================\n";

// === EJERCICIO 4 - PATRÓN STRATEGY ===

interface EstrategiaSalida {
    public function mostrar(string $mensaje): void;
}

class SalidaConsola implements EstrategiaSalida {
    public function mostrar(string $mensaje): void {
        echo "Consola: $mensaje\n";
    }
}

class SalidaJSON implements EstrategiaSalida {
    public function mostrar(string $mensaje): void {
        echo "JSON: " . json_encode(["mensaje" => $mensaje]) . "\n";
    }
}

class SalidaTXT implements EstrategiaSalida {
    public function mostrar(string $mensaje): void {
        file_put_contents("mensaje.txt", $mensaje . PHP_EOL, FILE_APPEND);
        echo "Mensaje guardado en mensaje.txt\n";
    }
}

class Mensajero {
    private EstrategiaSalida $salida;

    public function __construct(EstrategiaSalida $salida) {
        $this->salida = $salida;
    }

    public function setEstrategia(EstrategiaSalida $salida): void {
        $this->salida = $salida;
    }

    public function enviar(string $mensaje): void {
        $this->salida->mostrar($mensaje);
    }
}

// Uso:
$mensaje = "Este es un mensaje de prueba.";

$mensajero = new Mensajero(new SalidaConsola());
$mensajero->enviar($mensaje);

$mensajero->setEstrategia(new SalidaJSON());
$mensajero->enviar($mensaje);

$mensajero->setEstrategia(new SalidaTXT());
$mensajero->enviar($mensaje);

echo "\n";

// Fin del archivo
?>
