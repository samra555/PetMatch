import { View, Text, Image, StyleSheet, Dimensions } from 'react-native'
import { Gesture, GestureDetector } from 'react-native-gesture-handler'
import Animated, { useSharedValue, useAnimatedStyle, withSpring, runOnJS } from 'react-native-reanimated'

const SCREEN_WIDTH = Dimensions.get('window').width
const SWIPE_THRESHOLD = SCREEN_WIDTH * 0.35

interface Pet {
  id: string
  name: string
  breed: string
  age_months: number
  photo_url?: string | null
}

interface SwipeCardProps {
  pet: Pet
  onSwipe: (liked: boolean) => void
}

export default function SwipeCard({ pet, onSwipe }: SwipeCardProps) {
  const translateX = useSharedValue(0)
  const translateY = useSharedValue(0)

  const pan = Gesture.Pan()
    .onUpdate(e => {
      translateX.value = e.translationX
      translateY.value = e.translationY
    })
    .onEnd(() => {
      if (translateX.value > SWIPE_THRESHOLD) {
        runOnJS(onSwipe)(true)
      } else if (translateX.value < -SWIPE_THRESHOLD) {
        runOnJS(onSwipe)(false)
      }
      translateX.value = withSpring(0)
      translateY.value = withSpring(0)
    })

  const style = useAnimatedStyle(() => ({
    transform: [
      { translateX: translateX.value },
      { translateY: translateY.value },
      { rotate: `${(translateX.value / SCREEN_WIDTH) * 20}deg` },
    ],
  }))

  return (
    <GestureDetector gesture={pan}>
      <Animated.View style={[styles.card, style]}>
        <View style={styles.photoBox}>
          {pet.photo_url
            ? <Image source={{ uri: pet.photo_url }} style={styles.photo} />
            : <Text style={styles.emoji}>🐾</Text>}
        </View>
        <View style={styles.info}>
          <Text style={styles.name}>{pet.name}</Text>
          <Text style={styles.meta}>{pet.breed} · {Math.floor(pet.age_months / 12)}y</Text>
        </View>
      </Animated.View>
    </GestureDetector>
  )
}

const styles = StyleSheet.create({
  card:     { width: SCREEN_WIDTH - 32, backgroundColor: '#fff', borderRadius: 20, overflow: 'hidden', elevation: 4, shadowColor: '#000', shadowOpacity: 0.1, shadowRadius: 12 },
  photoBox: { height: 380, alignItems: 'center', justifyContent: 'center', backgroundColor: '#fde8d8' },
  photo:    { width: '100%', height: 380 },
  emoji:    { fontSize: 80 },
  info:     { padding: 16 },
  name:     { fontSize: 22, fontWeight: 'bold' },
  meta:     { color: '#6b7280', marginTop: 4 },
})

