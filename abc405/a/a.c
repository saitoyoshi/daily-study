#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int a,b;
  scanf("%d %d", &a, &b);
  if (b == 1 && (1600 <= a && a <= 2999)) {
	puts("Yes");
  } else if (b == 2 && (1200 <= a && a <= 2399)) {
	puts("Yes");
  } else {
	  puts("No");
  }
  return 0;
}
